<script setup lang="ts">
import { useForm, usePage } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    officialLabel,
    shipment,
    shippingLabel,
    waybill,
} from '@/routes/admin/orders';
import type { AdminOrderDetail } from '@/types/admin/order';

const props = defineProps<{ order: AdminOrderDetail }>();
const page = usePage();
const form = useForm({
    courier_code: props.order.shipping_details?.courier_code ?? '',
    courier_service_code:
        props.order.shipping_details?.courier_service_code ?? '',
    collection_method: 'pickup',
});
const trackingForm = useForm({
    courier: props.order.courier ?? '',
    tracking_number: props.order.tracking_number ?? '',
});

function submit(): void {
    if (
        window.confirm(
            'Buat pengiriman Biteship untuk pesanan ini? Biaya kurir akan dibebankan ke akun Biteship toko.',
        )
    ) {
        form.post(shipment.url(props.order.order_number), {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <Card>
        <CardHeader><CardTitle>Pengiriman Biteship</CardTitle></CardHeader>
        <CardContent class="grid gap-4">
            <InputError :message="page.props.errors.shipping_label" />
            <p
                v-if="order.shipping_status"
                class="text-sm text-muted-foreground"
            >
                Status kurir: {{ order.shipping_status }}
            </p>
            <p v-if="order.biteship_order_id" class="text-sm break-all">
                ID pengiriman: {{ order.biteship_order_id }}
            </p>
            <form
                v-else-if="
                    order.payment_status === 'completed' &&
                    ['paid', 'packed'].includes(order.status)
                "
                class="grid gap-4"
                @submit.prevent="submit"
            >
                <div class="grid gap-2">
                    <Label for="shipment-courier">Kode kurir</Label>
                    <Input
                        id="shipment-courier"
                        v-model="form.courier_code"
                        placeholder="Contoh: jne"
                        required
                    />
                    <InputError :message="form.errors.courier_code" />
                </div>
                <div class="grid gap-2">
                    <Label for="shipment-service">Kode layanan</Label>
                    <Input
                        id="shipment-service"
                        v-model="form.courier_service_code"
                        placeholder="Contoh: reg"
                        required
                    />
                    <InputError :message="form.errors.courier_service_code" />
                </div>
                <div class="grid gap-2">
                    <Label for="shipment-method">Penyerahan paket</Label>
                    <select
                        id="shipment-method"
                        v-model="form.collection_method"
                        class="h-11 rounded-md border border-input bg-background px-3 text-sm focus-visible:outline-2 focus-visible:outline-ring"
                    >
                        <option value="pickup">Dijemput kurir</option>
                        <option value="drop_off">Diantar ke agen</option>
                    </select>
                    <InputError :message="form.errors.collection_method" />
                </div>
                <InputError
                    v-for="(message, field) in form.errors"
                    :key="field"
                    :message="message"
                />
                <Button type="submit" :disabled="form.processing">{{
                    form.processing
                        ? 'Membuat pengiriman...'
                        : 'Buat Pengiriman'
                }}</Button>
            </form>
            <p
                v-else-if="!order.biteship_order_id"
                class="text-sm text-muted-foreground"
            >
                Pengiriman dapat dibuat setelah pembayaran lunas dan sebelum
                pesanan dikirim.
            </p>
            <form
                v-if="
                    order.payment_status === 'completed' &&
                    ['paid', 'packed', 'shipped'].includes(order.status)
                "
                class="grid gap-3 border-t pt-4"
                @submit.prevent="
                    trackingForm.patch(waybill.url(order.order_number), {
                        preserveScroll: true,
                    })
                "
            >
                <div class="grid gap-2">
                    <Label for="manual-courier">Nama kurir</Label
                    ><Input
                        id="manual-courier"
                        v-model="trackingForm.courier"
                        required
                    /><InputError :message="trackingForm.errors.courier" />
                </div>
                <div class="grid gap-2">
                    <Label for="manual-waybill">Nomor resi manual</Label
                    ><Input
                        id="manual-waybill"
                        v-model="trackingForm.tracking_number"
                        required
                    /><InputError
                        :message="trackingForm.errors.tracking_number"
                    />
                </div>
                <Button
                    type="submit"
                    variant="outline"
                    :disabled="trackingForm.processing"
                    >Simpan Resi</Button
                >
            </form>
            <Button v-if="order.tracking_number" variant="outline" as-child>
                <a
                    :href="shippingLabel.url(order.order_number)"
                    target="_blank"
                    rel="noopener"
                    >Buka Label Toko</a
                >
            </Button>
            <Button v-if="order.biteship_order_id" variant="outline" as-child>
                <a
                    :href="officialLabel.url(order.order_number)"
                    target="_blank"
                    rel="noopener"
                    >Unduh Label Resmi Biteship</a
                >
            </Button>
        </CardContent>
    </Card>
</template>
