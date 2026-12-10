export type Category = {
    name: string;
    slug: string;
    image: string;
    intro: string;
};

export type ServerCategory = {
    name: string;
    slug: string;
    image: string | null;
    intro: string | null;
};

export type Product = {
    name: string;
    category: string;
    price: string;
    image: string;
    swatches: string[];
};

export type JournalArticle = {
    title: string;
    excerpt: string;
    date: string;
    image: string;
};

export const asset = (path: string) => `/images/lette/${path}`;

const defaultCategoryImage = asset('stitch-hero.jpg');
const defaultCategoryIntro = 'Baju anak usia 2–5 tahun dari LETTE LITTLE.';

export const categories: Category[] = [
    {
        name: 'Dress',
        slug: 'dresses',
        image: asset('stitch-dresses.jpg'),
        intro: 'Dress anak untuk ulang tahun, foto keluarga, dan keseharian.',
    },
    {
        name: 'Romper',
        slug: 'rompers',
        image: asset('stitch-rompers.jpg'),
        intro: 'Romper satu potong yang mudah dipakai dan leluasa untuk bergerak.',
    },
    {
        name: 'Setelan',
        slug: 'sets',
        image: asset('stitch-sets.jpg'),
        intro: 'Setelan padu padan yang memudahkan memilih baju anak.',
    },
    {
        name: 'Piyama',
        slug: 'sleepwear',
        image: asset('stitch-sleepwear.jpg'),
        intro: 'Piyama anak untuk tidur malam yang nyaman.',
    },
];

/**
 * Prefer the active categories sent by the server; the static list only
 * covers an empty catalog.
 */
export const resolveCategories = (
    serverCategories?: ServerCategory[],
): Category[] =>
    serverCategories?.length
        ? serverCategories.map((category) => ({
              name: category.name,
              slug: category.slug,
              image: category.image ?? defaultCategoryImage,
              intro: category.intro ?? defaultCategoryIntro,
          }))
        : categories;

export const products: Product[] = [
    {
        name: 'Cloud Dress',
        category: 'Dresses',
        price: 'IDR 249.000',
        image: asset('stitch-product-dress.jpg'),
        swatches: ['#f5eadc', '#d8c2a9'],
    },
    {
        name: 'Little Bloom Romper',
        category: 'Rompers',
        price: 'IDR 229.000',
        image: asset('stitch-product-romper.jpg'),
        swatches: ['#efe2d2', '#b8b098'],
    },
    {
        name: 'Morning Set',
        category: 'Sets',
        price: 'IDR 279.000',
        image: asset('stitch-product-set.jpg'),
        swatches: ['#f0dfca', '#c8ad8d'],
    },
    {
        name: 'Luna Dress',
        category: 'Dresses',
        price: 'IDR 259.000',
        image: asset('stitch-product-luna.jpg'),
        swatches: ['#f7efe4', '#d6c9b7'],
    },
    {
        name: 'Cloud Sleep Set',
        category: 'Sleepwear',
        price: 'IDR 279.000',
        image: asset('stitch-product-sleep.jpg'),
        swatches: ['#f8ecdd', '#a89485'],
    },
];

export const benefits = [
    {
        title: 'Nyaman Dipakai',
        body: 'Baju anak yang dibuat agar nyaman untuk bergerak dan bermain.',
    },
    {
        title: 'Desain yang Dipikirkan',
        body: 'Dirancang untuk keseharian anak usia 2–5 tahun.',
    },
    {
        title: 'Dibuat dengan Cinta',
        body: 'Setiap detail dikerjakan dengan perhatian.',
    },
    {
        title: 'Dikemas dengan Rapi',
        body: 'Dikemas dengan rapi dan dikirim ke seluruh Indonesia.',
    },
];

export const journalArticles: JournalArticle[] = [
    {
        title: 'Cara Memilih Baju Anak yang Nyaman',
        excerpt:
            'Panduan sederhana memilih ukuran dan potongan baju untuk anak usia 2–5 tahun.',
        date: 'Segera hadir',
        image: asset('stitch-rompers.jpg'),
    },
    {
        title: 'Di Balik Koleksi Cloud Beginning',
        excerpt:
            'Cerita di balik palet warna dan desain koleksi terbaru LETTE LITTLE.',
        date: 'Segera hadir',
        image: asset('stitch-story.jpg'),
    },
    {
        title: 'Merawat Baju Anak Agar Tetap Nyaman',
        excerpt: 'Catatan praktis mencuci dan menyimpan baju anak sehari-hari.',
        date: 'Segera hadir',
        image: asset('stitch-sets.jpg'),
    },
];
