<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import {
    approve,
    create,
    destroy,
    edit,
    index,
    unpublish,
} from '@/routes/admin/reviews';

type Review = {
    id: number;
    customer_name: string;
    product_name: string | null;
    order_number: string | null;
    rating: number;
    comment: string;
    approved: boolean;
    created_at: string | null;
};
defineProps<{
    reviews: {
        data: Review[];
        total: number;
        current_page: number;
        last_page: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    missingCount: number;
}>();
const page = usePage();
const owner = computed(() => Boolean(page.props.auth.user?.is_super_admin));
const busy = ref(false);
function moderate(review: Review): void {
    router.post(
        review.approved ? unpublish.url(review.id) : approve.url(review.id),
        {},
        {
            preserveScroll: true,
            onStart: () => (busy.value = true),
            onFinish: () => (busy.value = false),
        },
    );
}
function remove(review: Review): void {
    if (
        confirm(
            'Pindahkan ulasan ' + review.customer_name + ' ke pemulihan data?',
        )
    ) {
        router.delete(destroy.url(review.id), {
            preserveScroll: true,
            onStart: () => (busy.value = true),
            onFinish: () => (busy.value = false),
        });
    }
}
defineOptions({
    layout: { breadcrumbs: [{ title: 'Ulasan pelanggan', href: index() }] },
});
</script>

<template>
    <div class="min-w-0 flex-1 space-y-5 p-4 md:p-6">
        <Head title="Ulasan pelanggan" />
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold">Ulasan pelanggan</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ reviews.total }} ulasan · {{ missingCount }} produk
                    pesanan lunas belum diulas.
                </p>
            </div>
            <Button v-if="owner" as-child
                ><Link :href="create()">Salin ulasan pelanggan</Link></Button
            >
        </div>
        <p class="text-sm text-muted-foreground">
            Ulasan terbit tampil di halaman produk. Hanya ulasan asli dari
            pembeli yang boleh ditambahkan.
        </p>
        <article
            v-for="review in reviews.data"
            :key="review.id"
            class="space-y-3 rounded-lg border bg-card p-4"
        >
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-semibold">{{ review.customer_name }}</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ review.product_name }} ·
                        {{
                            review.order_number ??
                            'Pesanan dipulihkan terlebih dahulu'
                        }}
                    </p>
                </div>
                <div class="text-right text-sm">
                    <p>{{ review.rating }} dari 5 bintang</p>
                    <p class="mt-1 font-medium">
                        {{
                            review.approved ? 'Terbit' : 'Menunggu pemeriksaan'
                        }}
                    </p>
                </div>
            </div>
            <p class="text-sm leading-relaxed break-words whitespace-pre-wrap">
                {{ review.comment }}
            </p>
            <footer class="flex flex-wrap items-center justify-between gap-3">
                <time class="text-xs text-muted-foreground">{{
                    review.created_at
                }}</time>
                <div class="flex flex-wrap gap-2">
                    <Button
                        variant="outline"
                        :disabled="busy"
                        @click="moderate(review)"
                        >{{
                            review.approved ? 'Sembunyikan' : 'Terbitkan'
                        }}</Button
                    ><template v-if="owner"
                        ><Button as-child variant="outline"
                            ><Link :href="edit(review.id)">Ubah</Link></Button
                        ><Button
                            variant="outline"
                            :disabled="busy"
                            @click="remove(review)"
                            >Hapus</Button
                        ></template
                    >
                </div>
            </footer>
        </article>
        <p
            v-if="!reviews.data.length"
            class="rounded-lg border border-dashed p-8 text-center text-muted-foreground"
        >
            Belum ada ulasan pelanggan.
        </p>
        <nav
            class="flex flex-wrap items-center justify-between gap-3 text-sm"
            aria-label="Halaman ulasan"
        >
            <p>
                Halaman {{ reviews.current_page }} dari {{ reviews.last_page }}
            </p>
            <div class="flex gap-2">
                <Button v-if="reviews.prev_page_url" as-child variant="outline"
                    ><Link :href="reviews.prev_page_url"
                        >Sebelumnya</Link
                    ></Button
                ><Button v-if="reviews.next_page_url" as-child variant="outline"
                    ><Link :href="reviews.next_page_url"
                        >Berikutnya</Link
                    ></Button
                >
            </div>
        </nav>
    </div>
</template>
