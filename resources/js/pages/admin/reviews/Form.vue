<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { index, store, update } from '@/routes/admin/reviews';

type Review = {
    id: number;
    customer_name: string;
    rating: number;
    comment: string;
    product_name: string;
    order_number: string;
};
type Item = {
    id: number;
    product_name: string;
    order_number: string;
    variant: string;
    customer_name: string;
};
const props = defineProps<{ review: Review | null; items: Item[] }>();
const form = useForm({
    ...(props.review ? {} : { order_item_id: '' }),
    customer_name: props.review?.customer_name ?? '',
    rating: props.review?.rating ?? 5,
    comment: props.review?.comment ?? '',
    customer_confirmed: false,
});
function submit(): void {
    if (props.review) {
        form.put(update.url(props.review.id));
    } else {
        form.post(store.url());
    }
}
defineOptions({
    layout: { breadcrumbs: [{ title: 'Ulasan pelanggan', href: index() }] },
});
</script>

<template>
    <div class="min-w-0 flex-1 space-y-5 p-4 md:p-6">
        <Head :title="review ? 'Ubah ulasan' : 'Salin ulasan pelanggan'" />
        <div>
            <h1 class="text-2xl font-semibold">
                {{ review ? 'Ubah ulasan' : 'Salin ulasan pelanggan' }}
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Masukkan ulasan yang pelanggan sampaikan untuk produk pesanan
                lunas.
            </p>
        </div>
        <form
            class="grid max-w-2xl gap-5 rounded-lg border bg-card p-5"
            @submit.prevent="submit"
        >
            <p v-if="review" class="text-sm">
                {{ review.order_number }} · {{ review.product_name }}
            </p>
            <label v-else class="grid gap-2 text-sm"
                >Produk dalam pesanan<select
                    v-model="form.order_item_id"
                    required
                    class="h-11 max-w-full min-w-0 rounded-md border border-input bg-background px-3 focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <option value="">Pilih produk pesanan</option>
                    <option
                        v-for="item in items"
                        :key="item.id"
                        :value="item.id"
                    >
                        {{ item.order_number }} · {{ item.product_name }} ·
                        {{ item.variant }} · {{ item.customer_name }}
                    </option></select
                ><span v-if="!items.length" class="text-muted-foreground"
                    >Tidak ada produk pesanan yang dapat diberi ulasan.</span
                ></label
            >
            <label class="grid gap-2 text-sm"
                >Nama pelanggan<Input
                    v-model="form.customer_name"
                    required
                    maxlength="120"
                    autocomplete="off"
            /></label>
            <label class="grid gap-2 text-sm"
                >Penilaian<select
                    v-model.number="form.rating"
                    required
                    class="h-11 rounded-md border border-input bg-background px-3 focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <option
                        v-for="rating in [1, 2, 3, 4, 5]"
                        :key="rating"
                        :value="rating"
                    >
                        {{ rating }} dari 5 bintang
                    </option>
                </select></label
            >
            <label class="grid gap-2 text-sm"
                >Isi ulasan<textarea
                    v-model="form.comment"
                    required
                    minlength="10"
                    maxlength="1000"
                    rows="5"
                    class="w-full rounded-md border border-input bg-background p-3 focus-visible:ring-2 focus-visible:ring-ring"
                />
            </label>
            <label class="flex items-start gap-3 text-sm leading-relaxed"
                ><input
                    v-model="form.customer_confirmed"
                    type="checkbox"
                    required
                    class="mt-1 size-4 accent-primary"
                />Saya menyalin ulasan asli yang diberikan pelanggan, tanpa
                mengarang isi atau penilaiannya.</label
            >
            <div
                v-if="form.hasErrors"
                role="alert"
                class="space-y-1 text-sm text-destructive"
            >
                <p v-for="error in form.errors" :key="error">{{ error }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <Button
                    :disabled="form.processing || (!review && !items.length)"
                    type="submit"
                    >{{
                        form.processing ? 'Menyimpan…' : 'Simpan ulasan'
                    }}</Button
                ><Button as-child variant="outline"
                    ><Link :href="index()">Kembali</Link></Button
                >
            </div>
        </form>
    </div>
</template>
