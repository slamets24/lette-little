<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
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
import { index, store, update } from '@/routes/admin/promos';

type Option = { id: number; name: string };
type Promo = {
    id: number;
    name: string;
    type: string;
    is_active: boolean;
    scope: string;
    buy_qty: number | null;
    free_qty: number | null;
    free_pick: string;
    min_unit_price: number | null;
    package_price: number | null;
    target_ids: number[] | null;
    components: { product_id: number; quantity: number }[] | null;
};
const props = defineProps<{
    promo: Promo | null;
    products: Option[];
    categories: Option[];
}>();
const form = useForm({
    name: props.promo?.name ?? '',
    type: props.promo?.type ?? 'bxgy',
    is_active: props.promo?.is_active ?? true,
    scope: props.promo?.scope ?? 'all',
    buy_qty: props.promo?.buy_qty ?? 2,
    free_qty: props.promo?.free_qty ?? 1,
    free_pick: props.promo?.free_pick ?? 'cheapest',
    min_unit_price: props.promo?.min_unit_price ?? '',
    package_price: props.promo?.package_price ?? '',
    target_ids: props.promo?.target_ids ?? [],
    components:
        props.promo?.components?.map((row) => ({
            product_id: String(row.product_id),
            quantity: row.quantity,
        })) ?? [],
});
const targets = computed(() =>
    form.scope === 'categories' ? props.categories : props.products,
);
function submit() {
    form.transform((data) => ({
        ...data,
        min_unit_price: data.min_unit_price === '' ? null : data.min_unit_price,
        package_price: data.package_price === '' ? null : data.package_price,
        components:
            data.type === 'bundle'
                ? data.components.map((row) => ({
                      ...row,
                      product_id: Number(row.product_id),
                  }))
                : [],
    }));

    if (props.promo) {
        form.patch(update.url(props.promo.id));
    } else {
        form.post(store.url());
    }
}
function errorFor(key: string) {
    return (form.errors as Record<string, string | undefined>)[key];
}
defineOptions({ layout: { breadcrumbs: [{ title: 'Promo', href: index() }] } });
</script>
<template>
    <div class="flex min-w-0 flex-1 flex-col gap-5 p-4 md:p-6">
        <Head :title="promo ? 'Ubah promo' : 'Tambah promo'" />
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-semibold">
                {{ promo ? 'Ubah promo' : 'Tambah promo' }}
            </h1>
            <Button variant="outline" as-child
                ><Link :href="index()">Kembali</Link></Button
            >
        </div>
        <form
            class="grid max-w-3xl gap-5 rounded-lg border bg-card p-4 md:p-6"
            @submit.prevent="submit"
        >
            <div class="grid gap-2">
                <Label for="name">Nama promo</Label
                ><Input id="name" v-model="form.name" required />
                <p v-if="form.errors.name" class="text-sm text-destructive">
                    {{ form.errors.name }}
                </p>
            </div>
            <div class="grid gap-2">
                <Label for="type">Jenis promo</Label
                ><Select v-model="form.type"
                    ><SelectTrigger id="type" class="w-full"
                        ><SelectValue /></SelectTrigger
                    ><SelectContent
                        ><SelectItem value="bxgy">Beli X gratis Y</SelectItem
                        ><SelectItem value="bundle"
                            >Harga paket</SelectItem
                        ></SelectContent
                    ></Select
                >
            </div>
            <template v-if="form.type === 'bxgy'">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="buy">Jumlah beli</Label
                        ><Input
                            id="buy"
                            v-model="form.buy_qty"
                            type="number"
                            min="1"
                            max="100"
                        />
                        <p
                            v-if="form.errors.buy_qty"
                            class="text-sm text-destructive"
                        >
                            {{ form.errors.buy_qty }}
                        </p>
                    </div>
                    <div class="grid gap-2">
                        <Label for="free">Jumlah gratis</Label
                        ><Input
                            id="free"
                            v-model="form.free_qty"
                            type="number"
                            min="1"
                            max="100"
                        />
                        <p
                            v-if="form.errors.free_qty"
                            class="text-sm text-destructive"
                        >
                            {{ form.errors.free_qty }}
                        </p>
                    </div>
                </div>
                <p class="text-sm text-muted-foreground">
                    Contoh: beli 2 gratis 1 berlaku ketika 3 barang yang
                    memenuhi syarat ada di keranjang.
                </p>
                <div class="grid gap-2">
                    <Label for="free-pick">Barang gratis</Label
                    ><Select v-model="form.free_pick"
                        ><SelectTrigger id="free-pick" class="w-full"
                            ><SelectValue /></SelectTrigger
                        ><SelectContent
                            ><SelectItem value="cheapest"
                                >Barang termurah dari produk yang memenuhi
                                syarat</SelectItem
                            ><SelectItem value="same_sku"
                                >Harus varian yang sama</SelectItem
                            ></SelectContent
                        ></Select
                    >
                </div>
                <div class="grid gap-2">
                    <Label for="min-price">Harga minimal per barang (Rp)</Label
                    ><Input
                        id="min-price"
                        v-model="form.min_unit_price"
                        type="number"
                        min="0"
                        placeholder="Tanpa batas minimal"
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="scope">Berlaku untuk</Label
                    ><Select
                        v-model="form.scope"
                        @update:model-value="form.target_ids = []"
                        ><SelectTrigger id="scope" class="w-full"
                            ><SelectValue /></SelectTrigger
                        ><SelectContent
                            ><SelectItem value="all">Semua produk</SelectItem
                            ><SelectItem value="products"
                                >Produk tertentu</SelectItem
                            ><SelectItem value="categories"
                                >Kategori tertentu</SelectItem
                            ></SelectContent
                        ></Select
                    >
                </div>
                <div
                    v-if="form.scope !== 'all'"
                    class="max-h-72 overflow-y-auto rounded-md border p-2"
                >
                    <label
                        v-for="target in targets"
                        :key="target.id"
                        class="flex min-h-11 items-center gap-2 px-2 text-sm"
                        ><input
                            v-model="form.target_ids"
                            type="checkbox"
                            :value="target.id"
                            class="size-4 accent-primary"
                        />{{ target.name }}</label
                    >
                    <p
                        v-if="!targets.length"
                        class="p-3 text-sm text-muted-foreground"
                    >
                        Belum ada pilihan.
                    </p>
                </div>
            </template>
            <template v-else>
                <div class="grid gap-2">
                    <Label for="package-price">Harga paket (Rp)</Label
                    ><Input
                        id="package-price"
                        v-model="form.package_price"
                        type="number"
                        min="0"
                        required
                    />
                    <p
                        v-if="form.errors.package_price"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.package_price }}
                    </p>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-medium">Isi paket</h2>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        @click="
                            form.components.push({
                                product_id: '',
                                quantity: 1,
                            })
                        "
                        >Tambah produk</Button
                    >
                </div>
                <div
                    v-for="(component, position) in form.components"
                    :key="position"
                    class="grid gap-3 rounded-md border p-3 sm:grid-cols-[minmax(0,1fr)_90px_auto]"
                >
                    <div class="grid gap-2">
                        <Label :for="'component-' + position">Produk</Label
                        ><Select v-model="component.product_id"
                            ><SelectTrigger
                                :id="'component-' + position"
                                class="w-full"
                                ><SelectValue
                                    placeholder="Pilih produk" /></SelectTrigger
                            ><SelectContent
                                ><SelectItem
                                    v-for="product in products"
                                    :key="product.id"
                                    :value="String(product.id)"
                                    >{{ product.name }}</SelectItem
                                ></SelectContent
                            ></Select
                        >
                        <p
                            v-if="
                                errorFor(
                                    'components.' + position + '.product_id',
                                )
                            "
                            class="text-sm text-destructive"
                        >
                            {{
                                errorFor(
                                    'components.' + position + '.product_id',
                                )
                            }}
                        </p>
                    </div>
                    <div class="grid gap-2">
                        <Label :for="'qty-' + position">Jumlah</Label
                        ><Input
                            :id="'qty-' + position"
                            v-model="component.quantity"
                            type="number"
                            min="1"
                            max="100"
                        />
                    </div>
                    <Button
                        type="button"
                        variant="ghost"
                        class="self-end text-destructive"
                        @click="form.components.splice(position, 1)"
                        >Hapus</Button
                    >
                </div>
                <p class="text-sm text-muted-foreground">
                    Potongan diberikan setelah seluruh isi paket tersedia. Harga
                    tidak akan menjadi negatif.
                </p>
            </template>
            <label class="flex min-h-9 items-center gap-2 text-sm"
                ><input
                    v-model="form.is_active"
                    type="checkbox"
                    class="size-4 accent-primary"
                />Aktifkan promo</label
            >
            <div
                v-if="Object.keys(form.errors).length"
                role="alert"
                class="grid gap-1 text-sm text-destructive"
            >
                <p v-for="(error, key) in form.errors" :key="key">
                    {{ error }}
                </p>
            </div>
            <Button
                type="submit"
                :disabled="form.processing"
                class="justify-self-start"
                >{{ form.processing ? 'Menyimpan...' : 'Simpan promo' }}</Button
            >
        </form>
    </div>
</template>
