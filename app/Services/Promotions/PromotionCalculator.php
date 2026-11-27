<?php

namespace App\Services\Promotions;

use App\Models\EventPromo;
use App\Models\Product;
use App\Models\Promo;

class PromotionCalculator
{
    public function unitPrice(Product $product, int $price, ?EventPromo $event = null): int
    {
        if (func_num_args() < 3) {
            $event = EventPromo::activeEvent();
        }
        $percent = (float) $product->discount_percent;
        if ($event?->discount_enabled && ($event->discount_scope === 'all' || in_array($product->id, array_map('intval', $event->selected_product_ids ?? []), true))) {
            $percent = max($percent, (float) $event->discount_percent);
        }
        $basisPoints = (int) round(min(100, max(0, $percent)) * 100);

        return intdiv(max(0, $price) * (10000 - $basisPoints) + 5000, 10000);
    }

    /**
     * @param  array<int, array{product_id:int, category_id:int, variant_id:int, quantity:int, unit_price:int}>  $lines
     * @return array{discount:int, promo_name:?string}
     */
    public function cartDiscount(array $lines): array
    {
        $remaining = array_values(array_filter($lines, fn (array $line) => $line['quantity'] > 0 && $line['unit_price'] >= 0));
        $subtotal = array_sum(array_map(fn (array $line) => $line['unit_price'] * $line['quantity'], $remaining));
        $discount = 0;
        $names = [];
        $promos = Promo::query()->where('is_active', true)->orderBy('id')->get();
        foreach (['bundle', 'bxgy'] as $type) {
            foreach ($promos->where('type', $type) as $promo) {
                $amount = $type === 'bundle' ? $this->bundleDiscount($promo, $remaining) : $this->buyGetDiscount($promo, $remaining);
                if ($amount > 0) {
                    $discount += $amount;
                    $names[] = $promo->name;
                }
            }
        }

        return ['discount' => min($subtotal, $discount), 'promo_name' => $names === [] ? null : mb_substr(implode(', ', $names), 0, 255)];
    }

    private function buyGetDiscount(Promo $promo, array &$remaining): int
    {
        $buy = (int) $promo->buy_qty;
        $free = (int) $promo->free_qty;
        if ($buy < 1 || $free < 1) {
            return 0;
        }
        $groups = [];
        foreach ($remaining as $index => $line) {
            $matches = $promo->scope === 'all' || in_array($line[$promo->scope === 'categories' ? 'category_id' : 'product_id'], array_map('intval', $promo->target_ids ?? []), true);
            if (! $matches || $line['unit_price'] < (int) ($promo->min_unit_price ?? 0) || $line['quantity'] < 1) {
                continue;
            }
            $group = $promo->free_pick === 'same_sku' ? $line['variant_id'] : 0;
            $groups[$group][] = $index;
        }
        $discount = 0;
        foreach ($groups as $indexes) {
            $quantity = array_sum(array_map(fn (int $index) => $remaining[$index]['quantity'], $indexes));
            $sets = intdiv($quantity, $buy + $free);
            if ($sets < 1) {
                continue;
            }
            $candidate = $remaining;
            $amount = $this->takeUnits($candidate, $indexes, $sets * $free);
            if ($amount > 0) {
                $this->takeUnits($candidate, $indexes, $sets * $buy, cheapest: false);
                $remaining = $candidate;
                $discount += $amount;
            }
        }

        return $discount;
    }

    private function bundleDiscount(Promo $promo, array &$remaining): int
    {
        $components = $promo->components ?? [];
        if ($components === [] || $promo->package_price === null) {
            return 0;
        }
        $sets = PHP_INT_MAX;
        $indexesByProduct = [];
        foreach ($components as $component) {
            $need = (int) ($component['quantity'] ?? 0);
            $productId = (int) ($component['product_id'] ?? 0);
            if ($need < 1 || isset($indexesByProduct[$productId])) {
                return 0;
            }
            $indexes = array_keys(array_filter($remaining, fn (array $line) => $line['product_id'] === $productId));
            $indexesByProduct[$productId] = $indexes;
            $available = array_sum(array_map(fn (int $index) => $remaining[$index]['quantity'], $indexes));
            $sets = min($sets, intdiv($available, $need));
        }
        if ($sets < 1 || $sets === PHP_INT_MAX) {
            return 0;
        }
        $candidate = $remaining;
        $cost = 0;
        foreach ($components as $component) {
            $cost += $this->takeUnits($candidate, $indexesByProduct[(int) $component['product_id']], $sets * (int) $component['quantity']);
        }
        $discount = max(0, $cost - $sets * (int) $promo->package_price);
        if ($discount > 0) {
            $remaining = $candidate;
        }

        return $discount;
    }

    private function takeUnits(array &$lines, array $indexes, int $quantity, bool $cheapest = true): int
    {
        usort($indexes, fn (int $a, int $b) => $cheapest ? $lines[$a]['unit_price'] <=> $lines[$b]['unit_price'] : $lines[$b]['unit_price'] <=> $lines[$a]['unit_price']);
        $cost = 0;
        foreach ($indexes as $index) {
            $take = min($quantity, $lines[$index]['quantity']);
            $cost += $take * $lines[$index]['unit_price'];
            $lines[$index]['quantity'] -= $take;
            $quantity -= $take;
            if ($quantity < 1) {
                break;
            }
        }

        return $cost;
    }
}
