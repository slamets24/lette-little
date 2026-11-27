<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, update } from '@/routes/admin/settings';

type Shipping = {
    biteship_enabled: boolean;
    couriers: string[];
    flat_shipping_cost: number;
    free_shipping_enabled: boolean;
    free_shipping_threshold: number;
    free_shipping_max_subsidy: number | null;
    free_shipping_starts_at: string | null;
    free_shipping_ends_at: string | null;
};
type Sale = {
    enabled: boolean;
    schedule_mode: string;
    weekday: number;
    percent: number;
    starts_at: string | null;
    ends_at: string | null;
};
const props = defineProps<{
    paymentSettings: {
        enabled: boolean;
        methods: string[];
        midtrans_channels: string[];
    };
    bankTransferSettings: {
        bank: string;
        account_name: string;
        account_number: string;
    };
    shippingSettings: Shipping;
    weekdaySaleSettings: Sale;
    couriers: Record<string, string>;
    midtransChannels: string[];
}>();
const payment = useForm({ section: 'payment', ...props.paymentSettings });
const bank = useForm({
    section: 'bank_transfer',
    ...props.bankTransferSettings,
});
const shipping = useForm({
    section: 'shipping',
    ...props.shippingSettings,
    free_shipping_max_subsidy:
        props.shippingSettings.free_shipping_max_subsidy ?? '',
    free_shipping_starts_at:
        props.shippingSettings.free_shipping_starts_at ?? '',
    free_shipping_ends_at: props.shippingSettings.free_shipping_ends_at ?? '',
});
const sale = useForm({
    section: 'weekday_sale',
    ...props.weekdaySaleSettings,
    starts_at: props.weekdaySaleSettings.starts_at ?? '',
    ends_at: props.weekdaySaleSettings.ends_at ?? '',
});
const weekdays = [
    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu',
    'Minggu',
];
defineOptions({
    layout: { breadcrumbs: [{ title: 'Pengaturan toko', href: index() }] },
});
</script>

<template>
    <div class="mx-auto flex w-full max-w-5xl flex-1 flex-col gap-6 p-4 md:p-6">
        <Head title="Pengaturan toko" />
        <header>
            <h1 class="text-2xl font-semibold">Pengaturan toko</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Atur pembayaran, rekening, ongkir, dan jadwal diskon.
            </p>
        </header>
        <form
            class="grid gap-4 rounded-lg border bg-background p-5"
            @submit.prevent="
                payment.patch(update.url(), { preserveScroll: true })
            "
        >
            <h2 class="text-lg font-semibold">Pembayaran</h2>
            <label class="flex min-h-10 items-center gap-3"
                ><input v-model="payment.enabled" type="checkbox" /> Aktifkan
                pembayaran</label
            >
            <fieldset class="grid gap-2">
                <legend class="mb-2 text-sm font-medium">
                    Metode pembayaran
                </legend>
                <label
                    v-for="(label, method) in {
                        bank_transfer: 'Transfer bank manual',
                        midtrans: 'Midtrans',
                    }"
                    :key="method"
                    class="flex min-h-10 items-center gap-3"
                    ><input
                        v-model="payment.methods"
                        type="checkbox"
                        :value="method"
                    />
                    {{ label }}</label
                >
            </fieldset>
            <fieldset
                v-if="payment.methods.includes('midtrans')"
                class="grid gap-2 sm:grid-cols-3"
            >
                <legend class="mb-2 text-sm font-medium">Kanal Midtrans</legend>
                <label
                    v-for="channel in midtransChannels"
                    :key="channel"
                    class="flex min-h-10 items-center gap-3"
                    ><input
                        v-model="payment.midtrans_channels"
                        type="checkbox"
                        :value="channel"
                    />
                    {{ channel.replaceAll('_', ' ') }}</label
                >
            </fieldset>
            <p
                v-for="error in payment.errors"
                :key="error"
                class="text-sm text-destructive"
                role="alert"
            >
                {{ error }}
            </p>
            <div class="flex items-center gap-3">
                <Button :disabled="payment.processing">{{
                    payment.processing ? 'Menyimpan...' : 'Simpan pembayaran'
                }}</Button>
                <p
                    v-if="payment.recentlySuccessful"
                    class="text-sm"
                    role="status"
                >
                    Pembayaran disimpan.
                </p>
            </div>
        </form>
        <form
            class="grid gap-4 rounded-lg border bg-background p-5"
            @submit.prevent="bank.patch(update.url(), { preserveScroll: true })"
        >
            <h2 class="text-lg font-semibold">Rekening transfer</h2>
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="grid gap-2">
                    <Label for="bank-name">Bank</Label
                    ><Input id="bank-name" v-model="bank.bank" required />
                </div>
                <div class="grid gap-2">
                    <Label for="bank-number">Nomor rekening</Label
                    ><Input
                        id="bank-number"
                        v-model="bank.account_number"
                        inputmode="numeric"
                        required
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="bank-owner">Atas nama</Label
                    ><Input
                        id="bank-owner"
                        v-model="bank.account_name"
                        required
                    />
                </div>
            </div>
            <p
                v-for="error in bank.errors"
                :key="error"
                class="text-sm text-destructive"
                role="alert"
            >
                {{ error }}
            </p>
            <div class="flex items-center gap-3">
                <Button :disabled="bank.processing">Simpan rekening</Button>
                <p v-if="bank.recentlySuccessful" class="text-sm" role="status">
                    Rekening disimpan.
                </p>
            </div>
        </form>
        <form
            class="grid gap-4 rounded-lg border bg-background p-5"
            @submit.prevent="
                shipping.patch(update.url(), { preserveScroll: true })
            "
        >
            <h2 class="text-lg font-semibold">Pengiriman</h2>
            <label class="flex min-h-10 items-center gap-3"
                ><input v-model="shipping.biteship_enabled" type="checkbox" />
                Gunakan tarif Biteship</label
            >
            <fieldset
                v-if="shipping.biteship_enabled"
                class="grid gap-2 sm:grid-cols-3"
            >
                <legend class="mb-2 text-sm font-medium">Kurir tersedia</legend>
                <label
                    v-for="(label, code) in couriers"
                    :key="code"
                    class="flex min-h-10 items-center gap-3"
                    ><input
                        v-model="shipping.couriers"
                        type="checkbox"
                        :value="code"
                    />
                    {{ label }}</label
                >
            </fieldset>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="flat-cost">Ongkir tetap (Rp)</Label
                    ><Input
                        id="flat-cost"
                        v-model="shipping.flat_shipping_cost"
                        type="number"
                        min="0"
                        required
                    />
                    <p class="text-xs text-muted-foreground">
                        Dipakai saat tarif Biteship dinonaktifkan.
                    </p>
                </div>
            </div>
            <label class="flex min-h-10 items-center gap-3"
                ><input
                    v-model="shipping.free_shipping_enabled"
                    type="checkbox"
                />
                Aktifkan subsidi ongkir</label
            >
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="free-threshold">Minimal belanja (Rp)</Label
                    ><Input
                        id="free-threshold"
                        v-model="shipping.free_shipping_threshold"
                        type="number"
                        min="0"
                        required
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="free-max">Subsidi maksimal (Rp)</Label
                    ><Input
                        id="free-max"
                        v-model="shipping.free_shipping_max_subsidy"
                        type="number"
                        min="0"
                        placeholder="Kosong: seluruh ongkir"
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="free-start">Berlaku mulai</Label
                    ><Input
                        id="free-start"
                        v-model="shipping.free_shipping_starts_at"
                        type="date"
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="free-end">Berlaku sampai</Label
                    ><Input
                        id="free-end"
                        v-model="shipping.free_shipping_ends_at"
                        type="date"
                    />
                </div>
            </div>
            <p
                v-for="error in shipping.errors"
                :key="error"
                class="text-sm text-destructive"
                role="alert"
            >
                {{ error }}
            </p>
            <div class="flex items-center gap-3">
                <Button :disabled="shipping.processing"
                    >Simpan pengiriman</Button
                >
                <p
                    v-if="shipping.recentlySuccessful"
                    class="text-sm"
                    role="status"
                >
                    Pengiriman disimpan.
                </p>
            </div>
        </form>
        <form
            class="grid gap-4 rounded-lg border bg-background p-5"
            @submit.prevent="sale.patch(update.url(), { preserveScroll: true })"
        >
            <h2 class="text-lg font-semibold">Diskon terjadwal</h2>
            <label class="flex min-h-10 items-center gap-3"
                ><input v-model="sale.enabled" type="checkbox" /> Aktifkan
                diskon toko</label
            >
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="sale-mode">Jadwal</Label
                    ><select
                        id="sale-mode"
                        v-model="sale.schedule_mode"
                        class="min-h-10 rounded-md border bg-background px-3"
                    >
                        <option value="weekday">Hari tertentu</option>
                        <option value="daterange">Rentang tanggal</option>
                    </select>
                </div>
                <div class="grid gap-2">
                    <Label for="sale-percent">Diskon (%)</Label
                    ><Input
                        id="sale-percent"
                        v-model="sale.percent"
                        type="number"
                        min="0"
                        max="100"
                        step="0.01"
                        required
                    />
                </div>
                <div v-if="sale.schedule_mode === 'weekday'" class="grid gap-2">
                    <Label for="sale-day">Hari</Label
                    ><select
                        id="sale-day"
                        v-model="sale.weekday"
                        class="min-h-10 rounded-md border bg-background px-3"
                    >
                        <option
                            v-for="(day, i) in weekdays"
                            :key="day"
                            :value="i + 1"
                        >
                            {{ day }}
                        </option>
                    </select>
                </div>
                <div class="grid gap-2">
                    <Label for="sale-start">Mulai</Label
                    ><Input
                        id="sale-start"
                        v-model="sale.starts_at"
                        type="date"
                        :required="sale.schedule_mode === 'daterange'"
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="sale-end">Sampai</Label
                    ><Input
                        id="sale-end"
                        v-model="sale.ends_at"
                        type="date"
                        :required="sale.schedule_mode === 'daterange'"
                    />
                </div>
            </div>
            <p
                v-for="error in sale.errors"
                :key="error"
                class="text-sm text-destructive"
                role="alert"
            >
                {{ error }}
            </p>
            <div class="flex items-center gap-3">
                <Button :disabled="sale.processing">Simpan diskon</Button>
                <p v-if="sale.recentlySuccessful" class="text-sm" role="status">
                    Diskon disimpan.
                </p>
            </div>
        </form>
    </div>
</template>
