<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, update } from '@/routes/admin/homepage';

type Banner = {
    id: string;
    link: string | null;
    desktop_image: string;
    mobile_image: string | null;
};
type Popup = {
    enabled: boolean;
    schedule_mode: string;
    weekday: number;
    starts_at: string | null;
    ends_at: string | null;
    title: string;
    subtitle: string;
    cta_text: string;
    cta_url: string;
};
const props = defineProps<{
    settings: {
        hero: Banner[];
        featuredProductIds: number[];
        socialLinks: { name: string; url: string }[];
        whatsappNumber: string;
        promoPopup: Popup;
    };
    products: { id: number; name: string }[];
}>();
const hero = useForm({
    section: 'hero',
    hero_action: 'save',
    hero_id: null as string | null,
    hero_link: '',
    hero_desktop_image: null as File | null,
    hero_mobile_image: null as File | null,
});
const featured = useForm({
    section: 'featured_products',
    featured_product_ids: [...props.settings.featuredProductIds],
});
const social = useForm({
    section: 'social_media',
    whatsapp_number: props.settings.whatsappNumber,
    social_links: props.settings.socialLinks.map((link) => ({ ...link })),
});
const popup = useForm({
    section: 'promo_popup',
    ...props.settings.promoPopup,
    starts_at: props.settings.promoPopup.starts_at ?? '',
    ends_at: props.settings.promoPopup.ends_at ?? '',
    image: null as File | null,
});
const weekdays = [
    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu',
    'Minggu',
];
function chooseImage(event: Event): File | null {
    return (event.target as HTMLInputElement).files?.[0] ?? null;
}
function editBanner(banner: Banner) {
    hero.reset();
    hero.hero_id = banner.id;
    hero.hero_link = banner.link ?? '';
}
function moveBanner(index: number, offset: number) {
    const ids = props.settings.hero.map((item) => item.id);
    [ids[index], ids[index + offset]] = [ids[index + offset], ids[index]];
    router.post(
        update.url(),
        { section: 'hero', hero_action: 'reorder', hero_order: ids },
        { preserveScroll: true },
    );
}
defineOptions({
    layout: { breadcrumbs: [{ title: 'Halaman depan', href: index() }] },
});
</script>

<template>
    <div class="mx-auto flex w-full max-w-5xl flex-1 flex-col gap-6 p-4 md:p-6">
        <Head title="Halaman depan" />
        <header>
            <h1 class="text-2xl font-semibold">Halaman depan</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Kelola banner, produk pilihan, kontak, dan popup promo.
            </p>
        </header>
        <section class="grid gap-4 rounded-lg border bg-background p-5">
            <h2 class="text-lg font-semibold">Banner utama</h2>
            <p
                v-if="!settings.hero.length"
                class="text-sm text-muted-foreground"
            >
                Belum ada banner tersimpan. Gambar bawaan tetap ditampilkan.
            </p>
            <div
                v-for="(banner, i) in settings.hero"
                :key="banner.id"
                class="flex flex-wrap items-center justify-between gap-3 border-b pb-3"
            >
                <div class="min-w-0">
                    <p class="font-medium">Banner {{ i + 1 }}</p>
                    <p class="text-sm break-all text-muted-foreground">
                        {{ banner.link || 'Tanpa tautan' }}
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <Button
                        variant="outline"
                        :disabled="i === 0"
                        @click="moveBanner(i, -1)"
                        >Naik</Button
                    ><Button
                        variant="outline"
                        :disabled="i === settings.hero.length - 1"
                        @click="moveBanner(i, 1)"
                        >Turun</Button
                    ><Button variant="outline" @click="editBanner(banner)"
                        >Edit</Button
                    ><Button
                        variant="destructive"
                        @click="
                            router.post(
                                update.url(),
                                {
                                    section: 'hero',
                                    hero_action: 'delete',
                                    hero_id: banner.id,
                                },
                                { preserveScroll: true },
                            )
                        "
                        >Hapus</Button
                    >
                </div>
            </div>
            <form
                class="grid gap-4"
                @submit.prevent="
                    hero.post(update.url(), {
                        preserveScroll: true,
                        onSuccess: () => hero.reset(),
                    })
                "
            >
                <h3 class="font-medium">
                    {{ hero.hero_id ? 'Edit banner' : 'Tambah banner' }}
                </h3>
                <div class="grid gap-2">
                    <Label for="hero-link">Tautan banner</Label
                    ><Input
                        id="hero-link"
                        v-model="hero.hero_link"
                        placeholder="/shop atau https://..."
                    />
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="hero-desktop">Gambar desktop</Label
                        ><Input
                            id="hero-desktop"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            :required="!hero.hero_id"
                            @change="
                                hero.hero_desktop_image = chooseImage($event)
                            "
                        />
                    </div>
                    <div class="grid gap-2">
                        <Label for="hero-mobile">Gambar ponsel (opsional)</Label
                        ><Input
                            id="hero-mobile"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            @change="
                                hero.hero_mobile_image = chooseImage($event)
                            "
                        />
                    </div>
                </div>
                <p class="text-xs text-muted-foreground">
                    Maksimal 4 MB per gambar. Gambar desktop juga dipakai di
                    ponsel jika gambar ponsel kosong.
                </p>
                <p
                    v-for="error in hero.errors"
                    :key="error"
                    class="text-sm text-destructive"
                    role="alert"
                >
                    {{ error }}
                </p>
                <div class="flex gap-2">
                    <Button :disabled="hero.processing">{{
                        hero.processing ? 'Mengunggah...' : 'Simpan banner'
                    }}</Button
                    ><Button
                        v-if="hero.hero_id"
                        type="button"
                        variant="outline"
                        @click="hero.reset()"
                        >Batal edit</Button
                    >
                </div>
            </form>
        </section>
        <form
            class="grid gap-4 rounded-lg border bg-background p-5"
            @submit.prevent="
                featured.post(update.url(), { preserveScroll: true })
            "
        >
            <h2 class="text-lg font-semibold">Produk pilihan</h2>
            <p v-if="!products.length" class="text-sm text-muted-foreground">
                Tambahkan produk aktif terlebih dahulu.
            </p>
            <div class="grid max-h-80 gap-2 overflow-y-auto sm:grid-cols-2">
                <label
                    v-for="product in products"
                    :key="product.id"
                    class="flex min-h-10 items-center gap-3"
                    ><input
                        v-model="featured.featured_product_ids"
                        type="checkbox"
                        :value="product.id"
                    />
                    {{ product.name }}</label
                >
            </div>
            <p
                v-for="error in featured.errors"
                :key="error"
                class="text-sm text-destructive"
                role="alert"
            >
                {{ error }}
            </p>
            <div class="flex items-center gap-3">
                <Button :disabled="featured.processing"
                    >Simpan produk pilihan</Button
                >
                <p v-if="featured.recentlySuccessful" role="status">
                    Disimpan.
                </p>
            </div>
        </form>
        <form
            class="grid gap-4 rounded-lg border bg-background p-5"
            @submit.prevent="
                social.post(update.url(), { preserveScroll: true })
            "
        >
            <h2 class="text-lg font-semibold">Kontak dan media sosial</h2>
            <div class="grid gap-2">
                <Label for="whatsapp">Nomor WhatsApp</Label
                ><Input
                    id="whatsapp"
                    v-model="social.whatsapp_number"
                    inputmode="tel"
                    placeholder="628..."
                    required
                />
            </div>
            <div
                v-for="(link, i) in social.social_links"
                :key="i"
                class="grid items-end gap-3 sm:grid-cols-[1fr_2fr_auto]"
            >
                <div class="grid gap-2">
                    <Label :for="`social-name-${i}`">Nama media sosial</Label
                    ><Input
                        :id="`social-name-${i}`"
                        v-model="link.name"
                        required
                    />
                </div>
                <div class="grid gap-2">
                    <Label :for="`social-url-${i}`">Alamat tautan</Label
                    ><Input
                        :id="`social-url-${i}`"
                        v-model="link.url"
                        type="url"
                        required
                    />
                </div>
                <Button
                    type="button"
                    variant="outline"
                    @click="social.social_links.splice(i, 1)"
                    >Hapus</Button
                >
            </div>
            <Button
                class="w-fit"
                type="button"
                variant="outline"
                @click="social.social_links.push({ name: '', url: '' })"
                >Tambah media sosial</Button
            >
            <p
                v-for="error in social.errors"
                :key="error"
                class="text-sm text-destructive"
                role="alert"
            >
                {{ error }}
            </p>
            <div class="flex items-center gap-3">
                <Button :disabled="social.processing">Simpan kontak</Button>
                <p v-if="social.recentlySuccessful" role="status">Disimpan.</p>
            </div>
        </form>
        <form
            class="grid gap-4 rounded-lg border bg-background p-5"
            @submit.prevent="popup.post(update.url(), { preserveScroll: true })"
        >
            <h2 class="text-lg font-semibold">Popup promo</h2>
            <label class="flex min-h-10 items-center gap-3"
                ><input v-model="popup.enabled" type="checkbox" /> Tampilkan
                popup</label
            >
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="popup-title">Judul</Label
                    ><Input id="popup-title" v-model="popup.title" required />
                </div>
                <div class="grid gap-2">
                    <Label for="popup-subtitle">Keterangan</Label
                    ><Input id="popup-subtitle" v-model="popup.subtitle" />
                </div>
                <div class="grid gap-2">
                    <Label for="popup-cta">Teks tombol</Label
                    ><Input id="popup-cta" v-model="popup.cta_text" required />
                </div>
                <div class="grid gap-2">
                    <Label for="popup-url">Tautan tombol</Label
                    ><Input id="popup-url" v-model="popup.cta_url" required />
                </div>
                <div class="grid gap-2">
                    <Label for="popup-image">Gambar promo</Label
                    ><Input
                        id="popup-image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        @change="popup.image = chooseImage($event)"
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="popup-mode">Jadwal</Label
                    ><select
                        id="popup-mode"
                        v-model="popup.schedule_mode"
                        class="min-h-10 rounded-md border bg-background px-3"
                    >
                        <option value="always">Setiap hari</option>
                        <option value="weekday">Hari tertentu</option>
                        <option value="daterange">Rentang tanggal</option>
                    </select>
                </div>
                <div
                    v-if="popup.schedule_mode === 'weekday'"
                    class="grid gap-2"
                >
                    <Label for="popup-day">Hari</Label
                    ><select
                        id="popup-day"
                        v-model="popup.weekday"
                        class="min-h-10 rounded-md border bg-background px-3"
                    >
                        <option
                            v-for="(day, i) in weekdays"
                            :key="day"
                            :value="i + 1"
                        >
                            {{ day }}
                        </option>
                    </select>
                </div>
                <div class="grid gap-2">
                    <Label for="popup-start">Mulai</Label
                    ><Input
                        id="popup-start"
                        v-model="popup.starts_at"
                        type="date"
                        :required="popup.schedule_mode === 'daterange'"
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="popup-end">Sampai</Label
                    ><Input
                        id="popup-end"
                        v-model="popup.ends_at"
                        type="date"
                        :required="popup.schedule_mode === 'daterange'"
                    />
                </div>
            </div>
            <p
                v-for="error in popup.errors"
                :key="error"
                class="text-sm text-destructive"
                role="alert"
            >
                {{ error }}
            </p>
            <div class="flex items-center gap-3">
                <Button :disabled="popup.processing">Simpan popup</Button>
                <p v-if="popup.recentlySuccessful" role="status">Disimpan.</p>
            </div>
        </form>
    </div>
</template>
