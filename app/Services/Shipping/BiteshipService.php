<?php

namespace App\Services\Shipping;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\StoreContentSetting;
use App\Services\Order\OrderFulfillmentManager;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class BiteshipService
{
    /** @return list<array<string, mixed>> */
    public function ratesForCart(iterable $cartItems, string $destinationPostalCode, ?int $subtotal = null): array
    {
        $items = $this->items($cartItems);
        $subtotal ??= (int) collect($items)->sum(fn (array $item): int => $item['value'] * $item['quantity']);
        $settings = StoreContentSetting::shippingSettings();
        if (! $settings['biteship_enabled']) {
            return $this->subsidize([['courier_code' => 'flat', 'courier_name' => 'Pengiriman Toko', 'courier_service_code' => 'standard', 'courier_service_name' => 'Standar', 'duration' => '', 'price' => max(0, (int) $settings['flat_shipping_cost'])]], $subtotal);
        }

        if (! $this->configured() || $settings['couriers'] === []) {
            throw ValidationException::withMessages(['shipping' => 'Pengiriman Biteship belum dikonfigurasi. Hubungi toko untuk melanjutkan.']);
        }

        $data = $this->request('/v1/rates/couriers', ['origin_postal_code' => (int) config('services.biteship.origin_postal_code'), 'destination_postal_code' => (int) $destinationPostalCode, 'couriers' => implode(',', $settings['couriers']), 'items' => $items]);
        $rates = [];
        foreach ($data['pricing'] ?? [] as $rate) {
            if (! is_array($rate) || ! in_array($rate['courier_code'] ?? '', $settings['couriers'], true) || empty($rate['courier_service_code']) || ! is_numeric($rate['price'] ?? null) || $rate['price'] < 0) {
                continue;
            }
            $rates[] = ['courier_code' => (string) $rate['courier_code'], 'courier_name' => (string) ($rate['courier_name'] ?? strtoupper($rate['courier_code'])), 'courier_service_code' => (string) $rate['courier_service_code'], 'courier_service_name' => (string) ($rate['courier_service_name'] ?? $rate['courier_service_code']), 'duration' => (string) ($rate['duration'] ?? ''), 'price' => (int) ceil((float) $rate['price'])];
        }
        if ($rates === []) {
            throw ValidationException::withMessages(['shipping' => 'Kurir tidak tersedia untuk kode pos ini. Periksa kembali alamat pengiriman.']);
        }

        usort($rates, fn (array $left, array $right): int => $left['price'] <=> $right['price']);

        return $this->subsidize($rates, $subtotal);
    }

    /** @return array<string, mixed> */
    public function selectedRateForCart(iterable $cartItems, string $destinationPostalCode, ?string $courierCode, ?string $serviceCode, ?int $subtotal = null): array
    {
        $rates = $this->ratesForCart($cartItems, $destinationPostalCode, $subtotal);
        if (! $courierCode && ! $serviceCode) {
            return $rates[0];
        }
        foreach ($rates as $rate) {
            if ($rate['courier_code'] === $courierCode && $rate['courier_service_code'] === $serviceCode) {
                return $rate;
            }
        }
        throw ValidationException::withMessages(['shipping' => 'Pilihan pengiriman sudah tidak tersedia. Periksa ongkir lagi.']);
    }

    /** @param array<string, string> $options */
    public function createShipment(Order $order, array $options): Order
    {
        return DB::transaction(function () use ($order, $options): Order {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);
            $locked->load(['items', 'customer', 'address', 'payment']);
            if ($locked->payment?->status !== PaymentStatus::Completed || ! in_array($locked->status, [OrderStatus::Paid, OrderStatus::Packed], true)) {
                throw ValidationException::withMessages(['shipping' => 'Pesanan harus lunas dan belum dikirim untuk membuat pengiriman.']);
            }
            if ($locked->biteship_order_id) {
                throw ValidationException::withMessages(['shipping' => 'Pengiriman untuk pesanan ini sudah dibuat.']);
            }
            $settings = StoreContentSetting::shippingSettings();
            if (! $settings['biteship_enabled'] || ! $this->configured() || ! config('services.biteship.origin_address') || ! config('services.biteship.origin_contact_phone') || ! in_array($options['courier_code'], $settings['couriers'], true)) {
                throw ValidationException::withMessages(['shipping' => 'Lengkapi konfigurasi asal pengiriman dan kurir Biteship.']);
            }
            $payload = [
                'origin_contact_name' => (string) config('services.biteship.origin_contact_name', config('app.name')),
                'origin_contact_phone' => (string) config('services.biteship.origin_contact_phone'),
                'origin_address' => (string) config('services.biteship.origin_address'),
                'origin_postal_code' => (int) config('services.biteship.origin_postal_code'),
                'origin_collection_method' => $options['collection_method'] ?? 'pickup',
                'destination_contact_name' => $locked->customer->name,
                'destination_contact_phone' => $locked->customer->phone,
                'destination_contact_email' => $locked->customer->email,
                'destination_address' => implode(', ', array_filter([$locked->address->address_line_1, $locked->address->address_line_2, $locked->address->city, $locked->address->province])),
                'destination_postal_code' => (int) $locked->address->postal_code,
                'courier_company' => $options['courier_code'],
                'courier_type' => $options['courier_service_code'],
                'delivery_type' => 'now',
                'reference_id' => $locked->order_number,
                'order_note' => $locked->notes ?? '',
                'items' => $this->items($locked->items),
            ];
            $data = $this->request('/v1/orders', $payload);
            if (empty($data['id']) || ! is_string($data['id'])) {
                throw ValidationException::withMessages(['shipping' => 'Biteship belum mengembalikan nomor pengiriman. Hubungi toko sebelum mencoba lagi.']);
            }
            $details = array_replace($locked->shipping_details ?? [], ['courier_code' => $options['courier_code'], 'courier_service_code' => $options['courier_service_code'], 'tracking_url' => data_get($data, 'courier.link')]);
            $locked->forceFill(['biteship_order_id' => $data['id'], 'shipping_details' => $details, 'shipping_status' => $data['status'] ?? 'confirmed', 'courier' => strtoupper($options['courier_code']), 'tracking_number' => data_get($data, 'courier.waybill_id') ?: $locked->tracking_number])->save();

            return $locked->fresh();
        });
    }

    /** @param array<string, mixed> $payload */
    public function handleWebhook(array $payload): void
    {
        $id = $payload['order_id'] ?? $payload['id'] ?? null;
        if (! is_string($id) || $id === '') {
            return;
        }
        DB::transaction(function () use ($id, $payload): void {
            $order = Order::query()->where('biteship_order_id', $id)->lockForUpdate()->first();
            if (! $order || in_array($order->status, [OrderStatus::Completed, OrderStatus::Cancelled], true) || $order->payment?->status !== PaymentStatus::Completed) {
                return;
            }
            $status = $payload['status'] ?? null;
            $waybill = $payload['courier_waybill_id'] ?? $payload['waybill_id'] ?? data_get($payload, 'courier.waybill_id');
            $progress = ['confirmed' => 0, 'scheduled' => 0, 'allocated' => 1, 'picking_up' => 2, 'picked' => 3, 'in_transit' => 4, 'dropping_off' => 5, 'delivered' => 6];
            $nextStatus = is_string($status) && $status !== '' ? $status : $order->shipping_status;
            if (isset($progress[$nextStatus], $progress[$order->shipping_status]) && $progress[$nextStatus] < $progress[$order->shipping_status]) {
                $nextStatus = $order->shipping_status;
            }
            $order->forceFill(['shipping_status' => $nextStatus, 'tracking_number' => is_string($waybill) && $waybill !== '' ? $waybill : $order->tracking_number])->save();
            $delivered = $status === 'delivered';
            if (! $delivered && ! in_array($status, ['picked', 'in_transit', 'dropping_off'], true)) {
                return;
            }
            $fulfillment = app(OrderFulfillmentManager::class);
            if ($order->status === OrderStatus::Paid) {
                $order = $fulfillment->transition($order, OrderStatus::Packed);
            }
            if ($order->status === OrderStatus::Packed) {
                $order = $fulfillment->transition($order, OrderStatus::Shipped, ['courier' => $order->courier, 'tracking_number' => $order->tracking_number]);
            }
            if ($delivered && $order->status === OrderStatus::Shipped) {
                $fulfillment->transition($order, OrderStatus::Completed);
            }
        });
    }

    public function officialLabelUrl(Order $order): string
    {
        $data = $this->request('/v1/orders/'.rawurlencode($order->biteship_order_id).'/shipping_labels', ['paper_size' => '10x15cm'], 'get');
        $url = data_get($data, 'shipping_label.file_url');
        if (! is_string($url) || ! filter_var($url, FILTER_VALIDATE_URL) || parse_url($url, PHP_URL_SCHEME) !== 'https') {
            throw ValidationException::withMessages(['shipping' => 'Label resmi belum tersedia.']);
        }

        return $url;
    }

    private function configured(): bool
    {
        return filled(config('services.biteship.api_key')) && (int) config('services.biteship.origin_postal_code') > 0;
    }

    /** @param array<string, mixed> $payload @return array<string, mixed> */
    private function request(string $endpoint, array $payload, string $method = 'post'): array
    {
        try {
            $request = Http::withHeaders(['Authorization' => (string) config('services.biteship.api_key')])->acceptJson()->timeout(20);
            $url = rtrim((string) config('services.biteship.base_url', 'https://api.biteship.com'), '/').$endpoint;
            $response = $method === 'get' ? $request->get($url, $payload) : $request->post($url, $payload);
        } catch (ConnectionException) {
            throw ValidationException::withMessages(['shipping' => 'Layanan pengiriman tidak dapat dihubungi. Coba periksa lagi sebentar.']);
        }
        if (! $response->successful() || $response->json('success') === false || ! is_array($response->json())) {
            throw ValidationException::withMessages(['shipping' => 'Biteship tidak dapat memproses permintaan. Periksa konfigurasi atau coba lagi.']);
        }

        return $response->json();
    }

    /** @return list<array<string, mixed>> */
    private function items(iterable $cartItems): array
    {
        return collect($cartItems)->map(fn ($item): array => [
            'name' => mb_substr((string) (data_get($item, 'product_name') ?? data_get($item, 'variant.product.name', 'Pakaian bayi')), 0, 50),
            'sku' => (string) (data_get($item, 'variant_sku') ?? data_get($item, 'sku') ?? data_get($item, 'variant.sku', '')),
            'category' => 'fashion',
            'value' => max(0, (int) (data_get($item, 'unit_price') ?? data_get($item, 'variant.price', 0))),
            'quantity' => max(1, (int) data_get($item, 'quantity', 1)),
            'weight' => max(1, (int) config('services.biteship.item_weight_grams', 250)),
        ])->values()->all();
    }

    /** @param list<array<string, mixed>> $rates @return list<array<string, mixed>> */
    private function subsidize(array $rates, int $subtotal): array
    {
        $settings = StoreContentSetting::shippingSettings();
        $cap = $settings['free_shipping_max_subsidy'];
        $subsidy = StoreContentSetting::qualifiesForFreeShipping($subtotal) ? ($cap === null ? PHP_INT_MAX : max(0, (int) $cap)) : 0;

        return array_map(function (array $rate) use ($subsidy): array {
            $rate['original_price'] = $rate['price'];
            $rate['price'] = max(0, $rate['price'] - $subsidy);

            return $rate;
        }, $rates);
    }
}
