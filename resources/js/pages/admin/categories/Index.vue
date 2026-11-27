<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { create, edit, destroy, index } from '@/routes/admin/categories';

type Category = {
    id: number;
    name: string;
    slug: string;
    parent: { name: string } | null;
    products_count: number;
    sort_order: number;
    is_active: boolean;
};
const props = defineProps<{ categories: Category[] }>();
const page = usePage();
const search = ref('');
const visible = computed(() =>
    props.categories.filter((row) =>
        row.name.toLocaleLowerCase().includes(search.value.toLocaleLowerCase()),
    ),
);
const canDelete = computed(() => Boolean(page.props.auth.user?.is_super_admin));
function remove(row: Category) {
    if (
        window.confirm('Pindahkan kategori ' + row.name + ' ke pemulihan data?')
    ) {
        router.delete(destroy.url(row.id), { preserveScroll: true });
    }
}
defineOptions({
    layout: { breadcrumbs: [{ title: 'Kategori', href: index() }] },
});
</script>
<template>
    <div class="flex min-w-0 flex-1 flex-col gap-5 p-4 md:p-6">
        <Head title="Kategori" />
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">Kategori</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Kelompokkan produk dan atur urutannya di toko.
                </p>
            </div>
            <Button as-child
                ><Link :href="create()">Tambah kategori</Link></Button
            >
        </div>
        <p
            v-if="$page.props.errors.category"
            role="alert"
            class="rounded-md border border-destructive/30 p-3 text-sm text-destructive"
        >
            {{ $page.props.errors.category }}
        </p>
        <div class="rounded-lg border bg-card">
            <div class="border-b p-4">
                <Input
                    v-model="search"
                    aria-label="Cari kategori"
                    placeholder="Cari kategori..."
                    class="max-w-sm"
                />
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-muted/40 text-muted-foreground">
                        <tr>
                            <th class="p-4 font-medium">Kategori</th>
                            <th class="p-4 font-medium">Induk</th>
                            <th class="p-4 font-medium">Produk</th>
                            <th class="p-4 font-medium">Urutan</th>
                            <th class="p-4 font-medium">Status</th>
                            <th class="p-4">
                                <span class="sr-only">Tindakan</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="row in visible" :key="row.id">
                            <td class="p-4">
                                <p class="font-medium">{{ row.name }}</p>
                                <p class="text-xs text-muted-foreground">
                                    {{ row.slug }}
                                </p>
                            </td>
                            <td class="p-4">{{ row.parent?.name ?? '—' }}</td>
                            <td class="p-4">{{ row.products_count }}</td>
                            <td class="p-4">{{ row.sort_order }}</td>
                            <td class="p-4">
                                <Badge
                                    :variant="
                                        row.is_active ? 'secondary' : 'outline'
                                    "
                                    >{{
                                        row.is_active ? 'Aktif' : 'Nonaktif'
                                    }}</Badge
                                >
                            </td>
                            <td class="p-4">
                                <div class="flex justify-end gap-2">
                                    <Button variant="outline" size="sm" as-child
                                        ><Link :href="edit(row.id)"
                                            >Ubah</Link
                                        ></Button
                                    ><Button
                                        v-if="canDelete"
                                        variant="ghost"
                                        size="sm"
                                        class="text-destructive"
                                        @click="remove(row)"
                                        >Hapus</Button
                                    >
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!visible.length">
                            <td
                                colspan="6"
                                class="p-8 text-center text-muted-foreground"
                            >
                                {{
                                    search
                                        ? 'Kategori tidak ditemukan.'
                                        : 'Belum ada kategori.'
                                }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
