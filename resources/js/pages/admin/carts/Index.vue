<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { destroy, index } from '@/routes/admin/carts';

type Item = {
    id: number;
    name: string;
    category: string | null;
    sku: string | null;
    size: string | null;
    color: string | null;
    price: number;
    quantity: number;
    line_total: number;
};
type Cart = {
    id: number;
    owner_name: string;
    owner_email: string | null;
    owner_type: string;
    last_activity: string | null;
    total_quantity: number;
    total: number;
    items: Item[];
};
defineProps<{
    carts: {
        data: Cart[];
        current_page: number;
        last_page: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    totalQuantity: number;
    cartCount: number;
}>();
const page = usePage();
const canDelete = computed(() => Boolean(page.props.auth.user?.is_super_admin));
const busy = ref(false);
const money = (value: number) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);
const dates = new Intl.DateTimeFormat('id-ID', {
    dateStyle: 'medium',
    timeStyle: 'short',
});
function remove(item: Item): void {
    if (confirm('Hapus ' + item.name + ' dari keranjang pelanggan?')) {
        router.delete(destroy.url(item.id), {
            preserveScroll: true,
            onStart: () => (busy.value = true),
            onFinish: () => (busy.value = false),
        });
    }
}
defineOptions({
    layout: { breadcrumbs: [{ title: 'Keranjang pelanggan', href: index() }] },
});
</script>

<template>
    <div class="min-w-0 flex-1 space-y-5 p-4 md:p-6">
        <Head title="Keranjang pelanggan" />
        <div>
            <h1 class="text-2xl font-semibold">Keranjang pelanggan</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                {{ cartCount }} keranjang berisi {{ totalQuantity }} produk.
                Nilai di bawah belum termasuk promo dan ongkir.
            </p>
        </div>
        <section
            v-for="cart in carts.data"
            :key="cart.id"
            class="min-w-0 overflow-hidden rounded-lg border bg-card"
        >
            <header
                class="flex flex-wrap items-start justify-between gap-3 border-b p-4"
            >
                <div>
                    <h2 class="font-semibold">
                        {{ cart.owner_name }}
                        <span
                            v-if="cart.owner_type === 'guest'"
                            class="text-sm font-normal text-muted-foreground"
                            >· Tamu #{{ cart.id }}</span
                        >
                    </h2>
                    <p
                        v-if="cart.owner_email"
                        class="text-sm text-muted-foreground"
                    >
                        {{ cart.owner_email }}
                    </p>
                    <p class="mt-1 text-xs text-muted-foreground">
                        Aktivitas terakhir:
                        {{
                            cart.last_activity
                                ? dates.format(new Date(cart.last_activity))
                                : 'Belum tercatat'
                        }}
                    </p>
                </div>
                <p class="text-sm">
                    {{ cart.total_quantity }} produk ·
                    <strong>{{ money(cart.total) }}</strong>
                </p>
            </header>
            <div
                class="overflow-x-auto"
                role="region"
                :aria-label="'Isi keranjang ' + cart.owner_name"
                tabindex="0"
            >
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="border-b bg-muted/40">
                        <tr>
                            <th class="p-3">Produk</th>
                            <th class="p-3">Varian</th>
                            <th class="p-3 text-right">Jumlah</th>
                            <th class="p-3 text-right">Nilai</th>
                            <th v-if="canDelete" class="p-3 text-right">
                                Tindakan
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="item in cart.items" :key="item.id">
                            <td class="p-3 font-medium">
                                {{ item.name }}
                                <p
                                    class="mt-1 text-xs font-normal text-muted-foreground"
                                >
                                    {{ item.sku }} · {{ item.category }}
                                </p>
                            </td>
                            <td class="p-3">
                                {{ item.size }} / {{ item.color }}
                            </td>
                            <td class="p-3 text-right">{{ item.quantity }}</td>
                            <td class="p-3 text-right">
                                {{ money(item.line_total) }}
                            </td>
                            <td v-if="canDelete" class="p-3 text-right">
                                <Button
                                    variant="outline"
                                    :disabled="busy"
                                    @click="remove(item)"
                                    >Hapus</Button
                                >
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
        <p
            v-if="!carts.data.length"
            class="rounded-lg border border-dashed p-8 text-center text-muted-foreground"
        >
            Belum ada keranjang berisi produk.
        </p>
        <nav
            class="flex flex-wrap items-center justify-between gap-3 text-sm"
            aria-label="Halaman keranjang"
        >
            <p>Halaman {{ carts.current_page }} dari {{ carts.last_page }}</p>
            <div class="flex gap-2">
                <Button v-if="carts.prev_page_url" as-child variant="outline"
                    ><Link :href="carts.prev_page_url">Sebelumnya</Link></Button
                ><Button v-if="carts.next_page_url" as-child variant="outline"
                    ><Link :href="carts.next_page_url">Berikutnya</Link></Button
                >
            </div>
        </nav>
    </div>
</template>
