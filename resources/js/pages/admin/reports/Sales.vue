<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import {
    index as sales,
    exportMethod as exportSales,
    template,
} from '@/actions/App/Http/Controllers/Admin/SalesReportController';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { index as ordersIndex, show as orderShow } from '@/routes/admin/orders';

type Order = {
    id: number;
    order_number: string;
    customer_name: string;
    customer_email: string;
    status: string;
    payment_status: string | null;
    items_count: number;
    total: number;
    created_at: string;
};
type Filters = {
    preset: string;
    from: string;
    to: string;
    search: string;
    status: string;
    payment_status: string;
    payment_method: string;
};
const props = defineProps<{
    orders: {
        data: Order[];
        total: number;
        current_page: number;
        last_page: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    filters: Filters;
    summary: Record<string, number>;
    topProducts: {
        name: string;
        sku: string;
        total_sold: number;
        total_revenue: number;
    }[];
    statusOptions: string[];
    paymentStatusOptions: string[];
}>();
const form = reactive({ ...props.filters });
const busy = ref(false);
const page = usePage();
const money = (value: number) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);
const dates = new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium' });
const statusLabel = (value: string | null) =>
    ({
        draft: 'Draf',
        pending_payment: 'Menunggu pembayaran',
        paid: 'Lunas',
        packed: 'Dikemas',
        shipped: 'Dikirim',
        completed: 'Selesai',
        cancelled: 'Dibatalkan',
        pending: 'Menunggu',
        failed: 'Gagal',
        refunded: 'Dikembalikan',
    })[value ?? ''] ??
    value ??
    'Belum ada';
function apply(): void {
    router.get(
        sales.url(),
        { ...form, ...(form.preset !== 'custom' ? { from: '', to: '' } : {}) },
        {
            preserveState: true,
            replace: true,
            onStart: () => (busy.value = true),
            onFinish: () => (busy.value = false),
        },
    );
}
defineOptions({
    layout: { breadcrumbs: [{ title: 'Laporan penjualan', href: sales() }] },
});
</script>

<template>
    <div class="min-w-0 flex-1 space-y-6 p-4 md:p-6">
        <Head title="Laporan penjualan" />
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold">Laporan penjualan</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Pantau pesanan dan pendapatan sesuai periode.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <Button as-child variant="outline"
                    ><a :href="template.url()">Template CSV</a></Button
                >
                <Button as-child
                    ><a :href="exportSales.url({ query: filters })"
                        >Unduh CSV</a
                    ></Button
                >
            </div>
        </div>
        <form
            class="grid gap-4 rounded-lg border bg-card p-4 sm:grid-cols-2 xl:grid-cols-4"
            @submit.prevent="apply"
        >
            <label class="grid gap-2 text-sm"
                >Periode<select
                    v-model="form.preset"
                    class="h-10 rounded-md border border-input bg-background px-3 focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <option value="today">Hari ini</option>
                    <option value="yesterday">Kemarin</option>
                    <option value="7d">7 hari terakhir</option>
                    <option value="30d">30 hari terakhir</option>
                    <option value="this_month">Bulan ini</option>
                    <option value="last_month">Bulan lalu</option>
                    <option value="this_year">Tahun ini</option>
                    <option value="all">Semua waktu</option>
                    <option value="custom">Pilih tanggal</option>
                </select></label
            >
            <label class="grid gap-2 text-sm"
                >Dari tanggal<Input
                    v-model="form.from"
                    type="date"
                    :disabled="form.preset !== 'custom'"
            /></label>
            <label class="grid gap-2 text-sm"
                >Sampai tanggal<Input
                    v-model="form.to"
                    type="date"
                    :disabled="form.preset !== 'custom'"
            /></label>
            <label class="grid gap-2 text-sm"
                >Cari pesanan atau pembeli<Input
                    v-model="form.search"
                    type="search"
                    maxlength="120"
            /></label>
            <label class="grid gap-2 text-sm"
                >Status pesanan<select
                    v-model="form.status"
                    class="h-10 rounded-md border border-input bg-background px-3 focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <option value="">Semua</option>
                    <option
                        v-for="status in statusOptions"
                        :key="status"
                        :value="status"
                    >
                        {{ statusLabel(status) }}
                    </option>
                </select></label
            >
            <label class="grid gap-2 text-sm"
                >Status pembayaran<select
                    v-model="form.payment_status"
                    class="h-10 rounded-md border border-input bg-background px-3 focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <option value="">Semua</option>
                    <option
                        v-for="status in paymentStatusOptions"
                        :key="status"
                        :value="status"
                    >
                        {{ statusLabel(status) }}
                    </option>
                </select></label
            >
            <label class="grid gap-2 text-sm"
                >Metode pembayaran<Input
                    v-model="form.payment_method"
                    placeholder="Contoh: midtrans"
                    maxlength="40"
            /></label>
            <div class="flex items-end">
                <Button type="submit" :disabled="busy">{{
                    busy ? 'Memuat…' : 'Terapkan filter'
                }}</Button>
            </div>
            <p
                v-if="Object.keys(page.props.errors).length"
                class="text-sm text-destructive sm:col-span-2"
                role="alert"
            >
                {{ Object.values(page.props.errors)[0] }}
            </p>
        </form>
        <dl
            class="grid divide-y rounded-lg border bg-card sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4"
        >
            <div class="p-4">
                <dt class="text-sm text-muted-foreground">Pesanan</dt>
                <dd class="mt-2 text-2xl font-semibold">
                    {{ summary.total_orders }}
                </dd>
                <p class="mt-1 text-xs text-muted-foreground">
                    {{ summary.paid_orders }} lunas,
                    {{ summary.pending_orders }} menunggu,
                    {{ summary.cancelled_orders }} batal
                </p>
            </div>
            <div class="p-4">
                <dt class="text-sm text-muted-foreground">Pendapatan lunas</dt>
                <dd class="mt-2 text-xl font-semibold">
                    {{ money(summary.net_revenue) }}
                </dd>
                <p class="mt-1 text-xs text-muted-foreground">
                    Pesanan lunas yang tidak dibatalkan
                </p>
            </div>
            <div class="p-4">
                <dt class="text-sm text-muted-foreground">Produk dibayar</dt>
                <dd class="mt-2 text-2xl font-semibold">
                    {{ summary.total_items_sold }}
                </dd>
            </div>
            <div class="p-4">
                <dt class="text-sm text-muted-foreground">
                    Rata-rata pesanan lunas
                </dt>
                <dd class="mt-2 text-xl font-semibold">
                    {{ money(summary.average_order_value) }}
                </dd>
            </div>
        </dl>
        <section class="space-y-3" aria-labelledby="sales-orders">
            <div class="flex flex-wrap justify-between gap-2">
                <h2 id="sales-orders" class="text-lg font-semibold">
                    Pesanan dalam periode
                </h2>
                <Button as-child size="sm" variant="link"
                    ><Link :href="ordersIndex()"
                        >Buka semua pesanan</Link
                    ></Button
                >
            </div>
            <div
                class="overflow-x-auto rounded-lg border bg-card"
                role="region"
                aria-label="Tabel penjualan"
                tabindex="0"
            >
                <table class="w-full min-w-[780px] text-left text-sm">
                    <thead class="border-b bg-muted/40">
                        <tr>
                            <th class="p-3">Pesanan</th>
                            <th class="p-3">Pembeli</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Pembayaran</th>
                            <th class="p-3 text-right">Produk</th>
                            <th class="p-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="order in orders.data" :key="order.id">
                            <td class="p-3">
                                <Link
                                    :href="orderShow(order.order_number)"
                                    class="font-medium underline underline-offset-4"
                                    >{{ order.order_number }}</Link
                                >
                                <p class="mt-1 text-xs text-muted-foreground">
                                    {{
                                        dates.format(new Date(order.created_at))
                                    }}
                                </p>
                            </td>
                            <td class="p-3">
                                {{ order.customer_name }}
                                <p class="text-xs text-muted-foreground">
                                    {{ order.customer_email }}
                                </p>
                            </td>
                            <td class="p-3">{{ statusLabel(order.status) }}</td>
                            <td class="p-3">
                                {{ statusLabel(order.payment_status) }}
                            </td>
                            <td class="p-3 text-right">
                                {{ order.items_count }}
                            </td>
                            <td class="p-3 text-right">
                                {{ money(order.total) }}
                            </td>
                        </tr>
                        <tr v-if="!orders.data.length">
                            <td
                                colspan="6"
                                class="p-8 text-center text-muted-foreground"
                            >
                                Belum ada pesanan untuk filter ini.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <nav
                class="flex flex-wrap items-center justify-between gap-3 text-sm"
                aria-label="Halaman laporan"
            >
                <p>
                    {{ orders.total }} pesanan · Halaman
                    {{ orders.current_page }} dari {{ orders.last_page }}
                </p>
                <div class="flex gap-2">
                    <Button
                        v-if="orders.prev_page_url"
                        as-child
                        variant="outline"
                        ><Link :href="orders.prev_page_url"
                            >Sebelumnya</Link
                        ></Button
                    ><Button
                        v-if="orders.next_page_url"
                        as-child
                        variant="outline"
                        ><Link :href="orders.next_page_url"
                            >Berikutnya</Link
                        ></Button
                    >
                </div>
            </nav>
        </section>
        <section class="space-y-3" aria-labelledby="top-products">
            <h2 id="top-products" class="text-lg font-semibold">
                Produk terlaris dari pembayaran lunas
            </h2>
            <div
                class="overflow-x-auto rounded-lg border bg-card"
                role="region"
                aria-label="Produk terlaris"
                tabindex="0"
            >
                <table class="w-full min-w-[480px] text-left text-sm">
                    <thead class="border-b bg-muted/40">
                        <tr>
                            <th class="p-3">Produk / SKU</th>
                            <th class="p-3 text-right">Terjual</th>
                            <th class="p-3 text-right">Nilai produk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="product in topProducts" :key="product.sku">
                            <td class="p-3">
                                {{ product.name }}
                                <p class="text-xs text-muted-foreground">
                                    {{ product.sku }}
                                </p>
                            </td>
                            <td class="p-3 text-right">
                                {{ product.total_sold }}
                            </td>
                            <td class="p-3 text-right">
                                {{ money(product.total_revenue) }}
                            </td>
                        </tr>
                        <tr v-if="!topProducts.length">
                            <td
                                colspan="3"
                                class="p-6 text-center text-muted-foreground"
                            >
                                Belum ada produk yang dibayar.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
