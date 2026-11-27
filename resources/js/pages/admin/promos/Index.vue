<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { index, create, edit, destroy, toggle } from '@/routes/admin/promos';
import {
    create as createEvent,
    edit as editEvent,
    destroy as destroyEvent,
    toggle as toggleEvent,
    duplicate,
} from '@/routes/admin/promos/events';

type Promo = {
    id: number;
    name: string;
    type: string;
    is_active: boolean;
    buy_qty: number | null;
    free_qty: number | null;
    package_price: number | null;
};
type EventPromo = {
    id: number;
    name: string;
    is_active: boolean;
    schedule_mode: string;
    starts_at: string | null;
    ends_at: string | null;
    status_label: string;
    discount_percent: string | number;
    discount_enabled: boolean;
    popup_enabled: boolean;
};
defineProps<{
    promos: Promo[];
    eventPromos: EventPromo[];
    activeWinningEventId: number | null;
}>();
const page = usePage();
const canDelete = computed(() => Boolean(page.props.auth.user?.is_super_admin));
function remove(id: number, event: boolean) {
    if (window.confirm('Pindahkan promo ini ke pemulihan data?')) {
        router.delete(event ? destroyEvent.url(id) : destroy.url(id), {
            preserveScroll: true,
        });
    }
}
function money(value: number | null) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value ?? 0);
}
defineOptions({ layout: { breadcrumbs: [{ title: 'Promo', href: index() }] } });
</script>
<template>
    <div class="flex min-w-0 flex-1 flex-col gap-6 p-4 md:p-6">
        <Head title="Promo" />
        <div>
            <h1 class="text-2xl font-semibold">Promo</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Atur penawaran keranjang dan jadwal diskon toko.
            </p>
        </div>
        <section class="rounded-lg border bg-card">
            <div
                class="flex flex-wrap items-center justify-between gap-4 border-b p-4 md:p-5"
            >
                <div>
                    <h2 class="font-semibold">Promo keranjang</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Paket dihitung lebih dulu, lalu promo beli gratis pada
                        barang yang tersisa.
                    </p>
                </div>
                <Button as-child
                    ><Link :href="create()">Tambah promo</Link></Button
                >
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-muted/40 text-muted-foreground">
                        <tr>
                            <th class="p-4 font-medium">Nama promo</th>
                            <th class="p-4 font-medium">Penawaran</th>
                            <th class="p-4 font-medium">Status</th>
                            <th class="p-4">
                                <span class="sr-only">Tindakan</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="promo in promos" :key="promo.id">
                            <td class="p-4 font-medium">{{ promo.name }}</td>
                            <td class="p-4">
                                {{
                                    promo.type === 'bundle'
                                        ? 'Paket ' + money(promo.package_price)
                                        : 'Beli ' +
                                          promo.buy_qty +
                                          ' gratis ' +
                                          promo.free_qty
                                }}
                            </td>
                            <td class="p-4">
                                <Badge
                                    :variant="
                                        promo.is_active
                                            ? 'secondary'
                                            : 'outline'
                                    "
                                    >{{
                                        promo.is_active ? 'Aktif' : 'Nonaktif'
                                    }}</Badge
                                >
                            </td>
                            <td class="p-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        @click="
                                            router.patch(
                                                toggle.url(promo.id),
                                                {},
                                                { preserveScroll: true },
                                            )
                                        "
                                        >{{
                                            promo.is_active
                                                ? 'Nonaktifkan'
                                                : 'Aktifkan'
                                        }}</Button
                                    ><Button
                                        variant="outline"
                                        size="sm"
                                        as-child
                                        ><Link :href="edit(promo.id)"
                                            >Ubah</Link
                                        ></Button
                                    ><Button
                                        v-if="canDelete"
                                        variant="ghost"
                                        size="sm"
                                        class="text-destructive"
                                        @click="remove(promo.id, false)"
                                        >Hapus</Button
                                    >
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!promos.length">
                            <td
                                colspan="4"
                                class="p-8 text-center text-muted-foreground"
                            >
                                Belum ada promo keranjang.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
        <section class="rounded-lg border bg-card">
            <div
                class="flex flex-wrap items-center justify-between gap-4 border-b p-4 md:p-5"
            >
                <div>
                    <h2 class="font-semibold">Event promo</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Jadwal tanggal didahulukan, lalu mingguan, lalu setiap
                        hari.
                    </p>
                </div>
                <Button as-child
                    ><Link :href="createEvent()">Tambah event</Link></Button
                >
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-muted/40 text-muted-foreground">
                        <tr>
                            <th class="p-4 font-medium">Event</th>
                            <th class="p-4 font-medium">Jadwal</th>
                            <th class="p-4 font-medium">Penawaran</th>
                            <th class="p-4 font-medium">Status</th>
                            <th class="p-4">
                                <span class="sr-only">Tindakan</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="event in eventPromos" :key="event.id">
                            <td class="p-4">
                                <p class="font-medium">{{ event.name }}</p>
                                <p
                                    v-if="event.id === activeWinningEventId"
                                    class="mt-1 text-xs text-primary"
                                >
                                    Sedang digunakan di toko
                                </p>
                            </td>
                            <td class="p-4">
                                <p>
                                    {{
                                        event.schedule_mode === 'always'
                                            ? 'Setiap hari'
                                            : event.schedule_mode === 'weekday'
                                              ? 'Mingguan'
                                              : 'Rentang tanggal'
                                    }}
                                </p>
                                <p
                                    v-if="event.starts_at || event.ends_at"
                                    class="mt-1 text-xs whitespace-nowrap text-muted-foreground"
                                >
                                    {{ event.starts_at?.slice(0, 10) ?? '—' }} –
                                    {{ event.ends_at?.slice(0, 10) ?? '—' }}
                                </p>
                            </td>
                            <td class="p-4">
                                <p v-if="event.discount_enabled">
                                    Diskon {{ event.discount_percent }}%
                                </p>
                                <p
                                    v-if="event.popup_enabled"
                                    class="text-xs text-muted-foreground"
                                >
                                    Popup toko aktif
                                </p>
                            </td>
                            <td class="p-4">
                                <Badge
                                    :variant="
                                        event.is_active
                                            ? 'secondary'
                                            : 'outline'
                                    "
                                    >{{ event.status_label }}</Badge
                                >
                            </td>
                            <td class="p-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        @click="
                                            router.patch(
                                                toggleEvent.url(event.id),
                                                {},
                                                { preserveScroll: true },
                                            )
                                        "
                                        >{{
                                            event.is_active
                                                ? 'Nonaktifkan'
                                                : 'Aktifkan'
                                        }}</Button
                                    ><Button
                                        variant="outline"
                                        size="sm"
                                        as-child
                                        ><Link :href="editEvent(event.id)"
                                            >Ubah</Link
                                        ></Button
                                    ><Button
                                        variant="ghost"
                                        size="sm"
                                        @click="
                                            router.post(duplicate.url(event.id))
                                        "
                                        >Salin</Button
                                    ><Button
                                        v-if="canDelete"
                                        variant="ghost"
                                        size="sm"
                                        class="text-destructive"
                                        @click="remove(event.id, true)"
                                        >Hapus</Button
                                    >
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!eventPromos.length">
                            <td
                                colspan="5"
                                class="p-8 text-center text-muted-foreground"
                            >
                                Belum ada event promo.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
