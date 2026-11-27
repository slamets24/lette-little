<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { index, store, update } from '@/routes/admin/collections';

type Collection = {
    id: number;
    name: string;
    slug: string;
    subtitle: string | null;
    description: string | null;
    banner_image: string | null;
    is_active: boolean;
    sort_order: number;
};
type Product = { id: number; name: string; is_active: boolean };
const props = defineProps<{
    collection: Collection | null;
    products: Product[];
    assignedProductIds: number[];
}>();
const search = ref('');
const form = useForm({
    name: props.collection?.name ?? '',
    slug: props.collection?.slug ?? '',
    description: props.collection?.description ?? '',
    subtitle: props.collection?.subtitle ?? '',
    sort_order: props.collection?.sort_order ?? 0,
    is_active: props.collection?.is_active ?? true,
    banner_image: null as File | null,
    remove_banner: false,
    product_ids: [...props.assignedProductIds],
});
const visible = computed(() =>
    props.products.filter((product) =>
        product.name
            .toLocaleLowerCase()
            .includes(search.value.toLocaleLowerCase()),
    ),
);
const selected = computed(() =>
    form.product_ids
        .map((id) => props.products.find((product) => product.id === id))
        .filter((product): product is Product => Boolean(product)),
);
function move(index: number, direction: number) {
    const next = index + direction;

    if (next < 0 || next >= form.product_ids.length) {
        return;
    }

    [form.product_ids[index], form.product_ids[next]] = [
        form.product_ids[next],
        form.product_ids[index],
    ];
}
function submit() {
    form.transform((data) => ({
        ...data,
        _method: props.collection ? 'patch' : 'post',
    })).post(props.collection ? update.url(props.collection.id) : store.url(), {
        preserveScroll: true,
    });
}
function file(event: Event): File | null {
    return (event.target as HTMLInputElement).files?.[0] ?? null;
}
function imageUrl(path: string) {
    return path.startsWith('/') || path.startsWith('http')
        ? path
        : '/storage/' + path;
}
defineOptions({
    layout: { breadcrumbs: [{ title: 'Koleksi', href: index() }] },
});
</script>
<template>
    <div class="flex min-w-0 flex-1 flex-col gap-5 p-4 md:p-6">
        <Head :title="collection ? 'Ubah koleksi' : 'Tambah koleksi'" />
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-semibold">
                {{ collection ? 'Ubah koleksi' : 'Tambah koleksi' }}
            </h1>
            <Button variant="outline" as-child
                ><Link :href="index()">Kembali</Link></Button
            >
        </div>
        <form
            class="grid max-w-5xl gap-5 lg:grid-cols-2"
            @submit.prevent="submit"
        >
            <section
                class="grid content-start gap-4 rounded-lg border bg-card p-4 md:p-5"
            >
                <div class="grid gap-2">
                    <Label for="name">Nama koleksi</Label
                    ><Input id="name" v-model="form.name" required />
                    <p v-if="form.errors.name" class="text-sm text-destructive">
                        {{ form.errors.name }}
                    </p>
                </div>
                <div class="grid gap-2">
                    <Label for="slug">Slug</Label
                    ><Input
                        id="slug"
                        v-model="form.slug"
                        placeholder="Otomatis dari nama"
                    />
                    <p v-if="form.errors.slug" class="text-sm text-destructive">
                        {{ form.errors.slug }}
                    </p>
                </div>
                <div class="grid gap-2">
                    <Label for="subtitle">Subjudul</Label
                    ><Input id="subtitle" v-model="form.subtitle" />
                </div>
                <div class="grid gap-2">
                    <Label for="description">Deskripsi</Label
                    ><Textarea
                        id="description"
                        v-model="form.description"
                        rows="3"
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="banner">Banner</Label
                    ><img
                        v-if="collection?.banner_image && !form.remove_banner"
                        :src="imageUrl(collection.banner_image)"
                        alt="Banner koleksi saat ini"
                        class="aspect-video w-full rounded border object-cover"
                    /><Input
                        id="banner"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        @change="form.banner_image = file($event)"
                    />
                    <p class="text-xs text-muted-foreground">
                        JPG, PNG, atau WebP. Maksimal 2 MB.
                    </p>
                    <p
                        v-if="form.errors.banner_image"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.banner_image }}
                    </p>
                    <label
                        v-if="collection?.banner_image"
                        class="flex min-h-9 items-center gap-2 text-sm"
                        ><input
                            v-model="form.remove_banner"
                            type="checkbox"
                            class="size-4 accent-primary"
                        />Hapus banner</label
                    >
                </div>
                <div class="grid gap-2">
                    <Label for="sort">Urutan koleksi</Label
                    ><Input
                        id="sort"
                        v-model="form.sort_order"
                        type="number"
                        min="0"
                    />
                </div>
                <label class="flex min-h-9 items-center gap-2 text-sm"
                    ><input
                        v-model="form.is_active"
                        type="checkbox"
                        class="size-4 accent-primary"
                    />Tampilkan koleksi di toko</label
                >
            </section>
            <section
                class="grid content-start gap-4 rounded-lg border bg-card p-4 md:p-5"
            >
                <div>
                    <h2 class="font-semibold">Produk koleksi</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Pilih produk, lalu atur urutan tampilnya.
                    </p>
                </div>
                <Input
                    v-model="search"
                    aria-label="Cari produk"
                    placeholder="Cari produk..."
                />
                <div class="max-h-64 overflow-y-auto rounded-md border p-2">
                    <label
                        v-for="product in visible"
                        :key="product.id"
                        class="flex min-h-11 items-center gap-2 px-2 text-sm"
                        ><input
                            v-model="form.product_ids"
                            type="checkbox"
                            :value="product.id"
                            class="size-4 accent-primary"
                        /><span
                            >{{ product.name
                            }}<span
                                v-if="!product.is_active"
                                class="text-muted-foreground"
                            >
                                (nonaktif)</span
                            ></span
                        ></label
                    >
                    <p
                        v-if="!visible.length"
                        class="p-3 text-sm text-muted-foreground"
                    >
                        Produk tidak ditemukan.
                    </p>
                </div>
                <p
                    v-if="form.errors.product_ids"
                    class="text-sm text-destructive"
                >
                    {{ form.errors.product_ids }}
                </p>
                <ol class="divide-y rounded-md border">
                    <li
                        v-for="(product, position) in selected"
                        :key="product.id"
                        class="flex items-center gap-2 p-3 text-sm"
                    >
                        <span class="min-w-0 flex-1"
                            >{{ position + 1 }}. {{ product.name }}</span
                        ><Button
                            type="button"
                            variant="outline"
                            size="sm"
                            :disabled="position === 0"
                            :aria-label="'Naikkan ' + product.name"
                            @click="move(position, -1)"
                            >Naik</Button
                        ><Button
                            type="button"
                            variant="outline"
                            size="sm"
                            :disabled="position === selected.length - 1"
                            :aria-label="'Turunkan ' + product.name"
                            @click="move(position, 1)"
                            >Turun</Button
                        >
                    </li>
                    <li
                        v-if="!selected.length"
                        class="p-3 text-sm text-muted-foreground"
                    >
                        Belum ada produk dipilih.
                    </li>
                </ol>
            </section>
            <div class="grid gap-2 lg:col-span-2">
                <p
                    v-for="(error, key) in form.errors"
                    :key="key"
                    role="alert"
                    class="text-sm text-destructive"
                >
                    {{ error }}
                </p>
                <Button
                    type="submit"
                    :disabled="form.processing"
                    class="justify-self-start"
                    >{{
                        form.processing ? 'Menyimpan...' : 'Simpan koleksi'
                    }}</Button
                >
            </div>
        </form>
    </div>
</template>
