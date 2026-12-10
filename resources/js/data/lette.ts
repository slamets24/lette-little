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
const defaultCategoryIntro = 'Kids clothing for ages 2–5 from LETTE LITTLE.';

export const categories: Category[] = [
    {
        name: 'Dresses',
        slug: 'dresses',
        image: asset('stitch-dresses.jpg'),
        intro: 'Dresses for birthdays, family photos, and everyday wear. Dress anak usia 2–5 tahun.',
    },
    {
        name: 'Rompers',
        slug: 'rompers',
        image: asset('stitch-rompers.jpg'),
        intro: 'Easy one-piece rompers made for movement and play. Romper anak usia 2–5 tahun.',
    },
    {
        name: 'Sets',
        slug: 'sets',
        image: asset('stitch-sets.jpg'),
        intro: 'Coordinated sets that make dressing simple. Setelan anak usia 2–5 tahun.',
    },
    {
        name: 'Sleepwear',
        slug: 'sleepwear',
        image: asset('stitch-sleepwear.jpg'),
        intro: 'Sleepwear for comfortable bedtimes. Piyama anak usia 2–5 tahun.',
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
        title: 'Made to Be Comfortable',
        body: 'Kids clothing designed for easy wear every day.',
    },
    {
        title: 'Thoughtful Design',
        body: 'Made for comfort, movement, and play.',
    },
    {
        title: 'Made with Love',
        body: 'Every detail is crafted with care.',
    },
    {
        title: 'Beautifully Packaged',
        body: 'Packed with love, delivered to you.',
    },
];

export const journalArticles: JournalArticle[] = [
    {
        title: 'How to Choose Comfortable Everyday Kids Clothes',
        excerpt:
            'A simple guide to sizing and relaxed fits for children aged 2–5.',
        date: 'June 18, 2026',
        image: asset('stitch-rompers.jpg'),
    },
    {
        title: 'Behind the Cloud Beginning Collection',
        excerpt:
            'Inside the moodboards, fabric tests, and quiet color palette that shaped our newest essentials.',
        date: 'June 12, 2026',
        image: asset('stitch-story.jpg'),
    },
    {
        title: 'Putting Together a Thoughtful Kids Gift',
        excerpt:
            'Our favorite combinations for a useful and beautiful gift for a 2–5 year old.',
        date: 'June 5, 2026',
        image: asset('stitch-sets.jpg'),
    },
];
