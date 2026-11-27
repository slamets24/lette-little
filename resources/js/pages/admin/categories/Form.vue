<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { index, store, update } from '@/routes/admin/categories';

type Category = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    parent_id: number | null;
    image_path: string | null;
    size_chart_path: string | null;
    sort_order: number;
    is_active: boolean;
};
const props = defineProps<{
    category: Category | null;
    parentCategories: { id: number; name: string }[];
}>();
const form = useForm({
    name: props.category?.name ?? '',
    slug: props.category?.slug ?? '',
    description: props.category?.description ?? '',
    parent_id: props.category?.parent_id
        ? String(props.category.parent_id)
        : 'none',
    sort_order: props.category?.sort_order ?? 0,
    is_active: props.category?.is_active ?? true,
    image: null as File | null,
    size_chart: null as File | null,
    remove_image: false,
    remove_size_chart: false,
});
function submit() {
    form.transform((data) => ({
        ...data,
        parent_id: data.parent_id === 'none' ? null : Number(data.parent_id),
        _method: props.category ? 'patch' : 'post',
    })).post(props.category ? update.url(props.category.id) : store.url(), {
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
    layout: { breadcrumbs: [{ title: 'Kategori', href: index() }] },
});
</script>
<template>
    <div class="flex flex-1 flex-col gap-5 p-4 md:p-6">
        <Head :title="category ? 'Ubah kategori' : 'Tambah kategori'" />
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-semibold">
                {{ category ? 'Ubah kategori' : 'Tambah kategori' }}
            </h1>
            <Button variant="outline" as-child
                ><Link :href="index()">Kembali</Link></Button
            >
        </div>
        <form
            class="grid max-w-3xl gap-5 rounded-lg border bg-card p-4 md:p-6"
            @submit.prevent="submit"
        >
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="name">Nama kategori</Label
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
            </div>
            <div class="grid gap-2">
                <Label for="description">Deskripsi</Label
                ><Textarea
                    id="description"
                    v-model="form.description"
                    rows="3"
                />
                <p
                    v-if="form.errors.description"
                    class="text-sm text-destructive"
                >
                    {{ form.errors.description }}
                </p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="parent">Kategori induk</Label
                    ><Select v-model="form.parent_id"
                        ><SelectTrigger id="parent" class="w-full"
                            ><SelectValue /></SelectTrigger
                        ><SelectContent
                            ><SelectItem value="none">Tanpa induk</SelectItem
                            ><SelectItem
                                v-for="parent in parentCategories"
                                :key="parent.id"
                                :value="String(parent.id)"
                                >{{ parent.name }}</SelectItem
                            ></SelectContent
                        ></Select
                    >
                    <p
                        v-if="form.errors.parent_id"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.parent_id }}
                    </p>
                </div>
                <div class="grid gap-2">
                    <Label for="sort">Urutan</Label
                    ><Input
                        id="sort"
                        v-model="form.sort_order"
                        type="number"
                        min="0"
                    />
                    <p
                        v-if="form.errors.sort_order"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.sort_order }}
                    </p>
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="image">Gambar kategori</Label
                    ><img
                        v-if="category?.image_path && !form.remove_image"
                        :src="imageUrl(category.image_path)"
                        alt="Gambar kategori saat ini"
                        class="h-28 w-36 rounded border object-cover"
                    /><Input
                        id="image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        @change="form.image = file($event)"
                    /><label
                        v-if="category?.image_path"
                        class="flex min-h-9 items-center gap-2 text-sm"
                        ><input
                            v-model="form.remove_image"
                            type="checkbox"
                            class="size-4 accent-primary"
                        />Hapus gambar</label
                    >
                    <p
                        v-if="form.errors.image"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.image }}
                    </p>
                </div>
                <div class="grid gap-2">
                    <Label for="size-chart">Panduan ukuran</Label
                    ><img
                        v-if="
                            category?.size_chart_path && !form.remove_size_chart
                        "
                        :src="imageUrl(category.size_chart_path)"
                        alt="Panduan ukuran saat ini"
                        class="h-28 w-36 rounded border object-contain"
                    /><Input
                        id="size-chart"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        @change="form.size_chart = file($event)"
                    /><label
                        v-if="category?.size_chart_path"
                        class="flex min-h-9 items-center gap-2 text-sm"
                        ><input
                            v-model="form.remove_size_chart"
                            type="checkbox"
                            class="size-4 accent-primary"
                        />Hapus panduan ukuran</label
                    >
                    <p
                        v-if="form.errors.size_chart"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.size_chart }}
                    </p>
                </div>
            </div>
            <p class="text-xs text-muted-foreground">
                JPG, PNG, atau WebP. Maksimal 2 MB per gambar.
            </p>
            <label class="flex min-h-9 items-center gap-2 text-sm"
                ><input
                    v-model="form.is_active"
                    type="checkbox"
                    class="size-4 accent-primary"
                />Tampilkan kategori di toko</label
            >
            <Button
                type="submit"
                :disabled="form.processing"
                class="justify-self-start"
                >{{
                    form.processing ? 'Menyimpan...' : 'Simpan kategori'
                }}</Button
            >
        </form>
    </div>
</template>
