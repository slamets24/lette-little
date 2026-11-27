<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { destroy, index, restore } from '@/routes/admin/restore';

type Record = {
    id: number;
    name: string;
    detail: string | null;
    deleted_at: string;
};
defineProps<{
    activeType: string;
    counts: { [key: string]: number };
    records: {
        data: Record[];
        current_page: number;
        last_page: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
}>();
const page = usePage();
const busy = ref(false);
const labels: { [key: string]: string } = {
    products: 'Produk',
    categories: 'Kategori',
    collections: 'Koleksi',
    promos: 'Promo',
    'event-promos': 'Event promo',
    testimonials: 'Ulasan',
    orders: 'Pesanan',
};
const dates = new Intl.DateTimeFormat('id-ID', {
    dateStyle: 'medium',
    timeStyle: 'short',
});
function recover(type: string, record: Record): void {
    router.post(
        restore.url({ type, id: record.id }),
        {},
        {
            preserveScroll: true,
            onStart: () => (busy.value = true),
            onFinish: () => (busy.value = false),
        },
    );
}
function erase(type: string, record: Record): void {
    if (
        confirm(
            'Hapus permanen "' +
                record.name +
                '"? Data tidak dapat dipulihkan lagi.',
        )
    ) {
        router.delete(destroy.url({ type, id: record.id }), {
            preserveScroll: true,
            onStart: () => (busy.value = true),
            onFinish: () => (busy.value = false),
        });
    }
}
defineOptions({
    layout: { breadcrumbs: [{ title: 'Pemulihan data', href: index() }] },
});
</script>

<template>
    <div class="min-w-0 flex-1 space-y-5 p-4 md:p-6">
        <Head title="Pemulihan data" />
        <div>
            <h1 class="text-2xl font-semibold">Pemulihan data</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Pulihkan data yang dihapus, atau hapus permanen setelah
                memeriksa hubungannya.
            </p>
        </div>
        <nav class="flex flex-wrap gap-2" aria-label="Jenis data">
            <Button
                v-for="(count, type) in counts"
                :key="type"
                as-child
                :variant="activeType === type ? 'default' : 'outline'"
                ><Link
                    :href="index({ query: { type } })"
                    :aria-current="activeType === type ? 'page' : undefined"
                    >{{ labels[type] ?? type }} ({{ count }})</Link
                ></Button
            >
        </nav>
        <p
            v-if="page.props.errors.record"
            role="alert"
            class="rounded-md border border-destructive/30 p-3 text-sm text-destructive"
        >
            {{ page.props.errors.record }}
        </p>
        <div
            class="overflow-x-auto rounded-lg border bg-card"
            role="region"
            aria-label="Data yang dapat dipulihkan"
            tabindex="0"
        >
            <table class="w-full min-w-[620px] text-left text-sm">
                <thead class="border-b bg-muted/40">
                    <tr>
                        <th class="p-3">Data</th>
                        <th class="p-3">Dihapus</th>
                        <th class="p-3 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="record in records.data" :key="record.id">
                        <td class="max-w-sm p-3 font-medium">
                            {{ record.name }}
                            <p
                                v-if="record.detail"
                                class="mt-1 line-clamp-2 text-xs font-normal break-words text-muted-foreground"
                            >
                                {{ record.detail }}
                            </p>
                        </td>
                        <td class="p-3">
                            {{ dates.format(new Date(record.deleted_at)) }}
                        </td>
                        <td class="p-3">
                            <div class="flex justify-end gap-2">
                                <Button
                                    variant="outline"
                                    :disabled="busy"
                                    @click="recover(activeType, record)"
                                    >Pulihkan</Button
                                ><Button
                                    variant="destructive"
                                    :disabled="busy"
                                    @click="erase(activeType, record)"
                                    >Hapus permanen</Button
                                >
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!records.data.length">
                        <td
                            colspan="3"
                            class="p-8 text-center text-muted-foreground"
                        >
                            Tidak ada
                            {{ (labels[activeType] ?? 'data').toLowerCase() }}
                            yang dihapus.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <nav
            class="flex flex-wrap items-center justify-between gap-3 text-sm"
            aria-label="Halaman pemulihan"
        >
            <p>
                {{ records.total }} data · Halaman
                {{ records.current_page }} dari {{ records.last_page }}
            </p>
            <div class="flex gap-2">
                <Button v-if="records.prev_page_url" as-child variant="outline"
                    ><Link :href="records.prev_page_url"
                        >Sebelumnya</Link
                    ></Button
                ><Button v-if="records.next_page_url" as-child variant="outline"
                    ><Link :href="records.next_page_url"
                        >Berikutnya</Link
                    ></Button
                >
            </div>
        </nav>
    </div>
</template>
