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
import { index } from '@/routes/admin/promos';
import { store, update } from '@/routes/admin/promos/events';

type EventPromo = {
    id: number;
    name: string;
    is_active: boolean;
    schedule_mode: string;
    weekday: number | null;
    starts_at: string | null;
    ends_at: string | null;
    discount_enabled: boolean;
    discount_percent: string | number;
    discount_scope: string;
    selected_product_ids: number[] | null;
    popup_enabled: boolean;
    popup_title: string | null;
    popup_subtitle: string | null;
    popup_cta_text: string | null;
    popup_cta_url: string | null;
    popup_image: string | null;
};
const props = defineProps<{
    eventPromo: EventPromo | null;
    products: { id: number; name: string }[];
    weekdays: Record<string, string>;
}>();
const form = useForm({
    name: props.eventPromo?.name ?? '',
    is_active: props.eventPromo?.is_active ?? true,
    schedule_mode: props.eventPromo?.schedule_mode ?? 'always',
    weekday: String(props.eventPromo?.weekday ?? 5),
    starts_at: props.eventPromo?.starts_at?.slice(0, 10) ?? '',
    ends_at: props.eventPromo?.ends_at?.slice(0, 10) ?? '',
    discount_enabled: props.eventPromo?.discount_enabled ?? true,
    discount_percent: props.eventPromo?.discount_percent ?? 10,
    discount_scope: props.eventPromo?.discount_scope ?? 'all',
    selected_product_ids: props.eventPromo?.selected_product_ids ?? [],
    popup_enabled: props.eventPromo?.popup_enabled ?? false,
    popup_title: props.eventPromo?.popup_title ?? '',
    popup_subtitle: props.eventPromo?.popup_subtitle ?? '',
    popup_cta_text: props.eventPromo?.popup_cta_text ?? 'Belanja sekarang',
    popup_cta_url: props.eventPromo?.popup_cta_url ?? '/shop',
    popup_image: null as File | null,
});
function submit() {
    form.transform((data) => ({
        ...data,
        weekday: data.schedule_mode === 'weekday' ? Number(data.weekday) : null,
        starts_at: data.starts_at || null,
        ends_at: data.ends_at || null,
        _method: props.eventPromo ? 'patch' : 'post',
    })).post(props.eventPromo ? update.url(props.eventPromo.id) : store.url(), {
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
defineOptions({ layout: { breadcrumbs: [{ title: 'Promo', href: index() }] } });
</script>
<template>
    <div class="flex min-w-0 flex-1 flex-col gap-5 p-4 md:p-6">
        <Head :title="eventPromo ? 'Ubah event promo' : 'Tambah event promo'" />
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-semibold">
                {{ eventPromo ? 'Ubah event promo' : 'Tambah event promo' }}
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
                <h2 class="font-semibold">Jadwal dan diskon</h2>
                <div class="grid gap-2">
                    <Label for="name">Nama event</Label
                    ><Input id="name" v-model="form.name" required />
                    <p v-if="form.errors.name" class="text-sm text-destructive">
                        {{ form.errors.name }}
                    </p>
                </div>
                <div class="grid gap-2">
                    <Label for="schedule">Jadwal</Label
                    ><Select v-model="form.schedule_mode"
                        ><SelectTrigger id="schedule" class="w-full"
                            ><SelectValue /></SelectTrigger
                        ><SelectContent
                            ><SelectItem value="always">Setiap hari</SelectItem
                            ><SelectItem value="weekday"
                                >Setiap hari tertentu</SelectItem
                            ><SelectItem value="daterange"
                                >Rentang tanggal</SelectItem
                            ></SelectContent
                        ></Select
                    >
                </div>
                <div v-if="form.schedule_mode === 'weekday'" class="grid gap-2">
                    <Label for="weekday">Hari</Label
                    ><Select v-model="form.weekday"
                        ><SelectTrigger id="weekday" class="w-full"
                            ><SelectValue /></SelectTrigger
                        ><SelectContent
                            ><SelectItem
                                v-for="(name, day) in weekdays"
                                :key="day"
                                :value="String(day)"
                                >{{ name }}</SelectItem
                            ></SelectContent
                        ></Select
                    >
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="starts">Mulai tanggal</Label
                        ><Input
                            id="starts"
                            v-model="form.starts_at"
                            type="date"
                            :required="form.schedule_mode === 'daterange'"
                        />
                        <p
                            v-if="form.errors.starts_at"
                            class="text-sm text-destructive"
                        >
                            {{ form.errors.starts_at }}
                        </p>
                    </div>
                    <div class="grid gap-2">
                        <Label for="ends">Sampai tanggal</Label
                        ><Input
                            id="ends"
                            v-model="form.ends_at"
                            type="date"
                            :required="form.schedule_mode === 'daterange'"
                        />
                        <p
                            v-if="form.errors.ends_at"
                            class="text-sm text-destructive"
                        >
                            {{ form.errors.ends_at }}
                        </p>
                    </div>
                </div>
                <p class="text-xs text-muted-foreground">
                    Mengikuti waktu Jakarta. Tanggal akhir berlaku sampai akhir
                    hari. Kosongkan untuk tanpa batas pada jadwal harian atau
                    mingguan.
                </p>
                <label class="flex min-h-9 items-center gap-2 text-sm"
                    ><input
                        v-model="form.discount_enabled"
                        type="checkbox"
                        class="size-4 accent-primary"
                    />Berikan diskon produk</label
                >
                <template v-if="form.discount_enabled"
                    ><div class="grid gap-2">
                        <Label for="percent">Diskon (%)</Label
                        ><Input
                            id="percent"
                            v-model="form.discount_percent"
                            type="number"
                            min="0"
                            max="100"
                            step="0.01"
                        />
                        <p
                            v-if="form.errors.discount_percent"
                            class="text-sm text-destructive"
                        >
                            {{ form.errors.discount_percent }}
                        </p>
                    </div>
                    <div class="grid gap-2">
                        <Label for="scope">Berlaku untuk</Label
                        ><Select v-model="form.discount_scope"
                            ><SelectTrigger id="scope" class="w-full"
                                ><SelectValue /></SelectTrigger
                            ><SelectContent
                                ><SelectItem value="all"
                                    >Semua produk</SelectItem
                                ><SelectItem value="products"
                                    >Produk tertentu</SelectItem
                                ></SelectContent
                            ></Select
                        >
                    </div>
                    <div
                        v-if="form.discount_scope === 'products'"
                        class="max-h-64 overflow-y-auto rounded-md border p-2"
                    >
                        <label
                            v-for="product in products"
                            :key="product.id"
                            class="flex min-h-11 items-center gap-2 px-2 text-sm"
                            ><input
                                v-model="form.selected_product_ids"
                                type="checkbox"
                                :value="product.id"
                                class="size-4 accent-primary"
                            />{{ product.name }}</label
                        >
                    </div>
                    <p class="text-xs text-muted-foreground">
                        Jika produk sudah didiskon, persentase terbesar yang
                        digunakan.
                    </p></template
                >
                <label class="flex min-h-9 items-center gap-2 text-sm"
                    ><input
                        v-model="form.is_active"
                        type="checkbox"
                        class="size-4 accent-primary"
                    />Aktifkan event sesuai jadwal</label
                >
            </section>
            <section
                class="grid content-start gap-4 rounded-lg border bg-card p-4 md:p-5"
            >
                <h2 class="font-semibold">Popup toko</h2>
                <label class="flex min-h-9 items-center gap-2 text-sm"
                    ><input
                        v-model="form.popup_enabled"
                        type="checkbox"
                        class="size-4 accent-primary"
                    />Tampilkan popup selama event aktif</label
                ><template v-if="form.popup_enabled"
                    ><div class="grid gap-2">
                        <Label for="popup-title">Judul</Label
                        ><Input
                            id="popup-title"
                            v-model="form.popup_title"
                            required
                        />
                    </div>
                    <div class="grid gap-2">
                        <Label for="popup-subtitle">Keterangan</Label
                        ><Textarea
                            id="popup-subtitle"
                            v-model="form.popup_subtitle"
                            rows="3"
                        />
                    </div>
                    <div class="grid gap-2">
                        <Label for="cta-text">Teks tombol</Label
                        ><Input
                            id="cta-text"
                            v-model="form.popup_cta_text"
                            required
                        />
                    </div>
                    <div class="grid gap-2">
                        <Label for="cta-url">Tujuan tombol</Label
                        ><Input
                            id="cta-url"
                            v-model="form.popup_cta_url"
                            placeholder="/shop"
                            required
                        />
                        <p
                            v-if="form.errors.popup_cta_url"
                            class="text-sm text-destructive"
                        >
                            {{ form.errors.popup_cta_url }}
                        </p>
                    </div>
                    <div class="grid gap-2">
                        <Label for="popup-image">Gambar popup</Label
                        ><img
                            v-if="eventPromo?.popup_image"
                            :src="imageUrl(eventPromo.popup_image)"
                            alt="Gambar popup saat ini"
                            class="max-h-64 w-full rounded border object-contain"
                        /><Input
                            id="popup-image"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            @change="form.popup_image = file($event)"
                        />
                        <p class="text-xs text-muted-foreground">
                            JPG, PNG, atau WebP. Maksimal 4 MB.
                        </p>
                        <p
                            v-if="form.errors.popup_image"
                            class="text-sm text-destructive"
                        >
                            {{ form.errors.popup_image }}
                        </p>
                    </div></template
                >
                <p v-else class="text-sm text-muted-foreground">
                    Event tetap dapat memberikan diskon tanpa popup.
                </p>
            </section>
            <div class="grid gap-2 lg:col-span-2">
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
                    >{{
                        form.processing ? 'Menyimpan...' : 'Simpan event'
                    }}</Button
                >
            </div>
        </form>
    </div>
</template>
