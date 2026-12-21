export type Category = {
    name: string;
    slug: string;
    image: string | null;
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

const legacyPlaceholderPrefix = '/images/lette/stitch-';
const defaultCategoryIntro =
    'Baby and toddler clothing for ages 0–5 from LETTE LITTLE.';

export const categories: Category[] = [
    {
        name: 'Dresses',
        slug: 'dresses',
        image: null,
        intro: 'Dresses for birthdays, family photos, and everyday wear. Dress bayi dan balita.',
    },
    {
        name: 'Rompers',
        slug: 'rompers',
        image: null,
        intro: 'Easy one-piece rompers made for movement and play. Romper bayi dan balita.',
    },
    {
        name: 'Sets',
        slug: 'sets',
        image: null,
        intro: 'Coordinated sets that make dressing simple. Setelan bayi dan balita.',
    },
    {
        name: 'Sleepwear',
        slug: 'sleepwear',
        image: null,
        intro: 'Sleepwear for comfortable bedtimes. Piyama bayi dan balita.',
    },
];

/**
 * Categories without an uploaded photo (or still pointing at the old
 * placeholder photos) render an illustrated card instead.
 */
const usableCategoryImage = (image: string | null): string | null =>
    image && !image.startsWith(legacyPlaceholderPrefix) ? image : null;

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
              image: usableCategoryImage(category.image),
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
        title: 'How to Choose Comfortable Everyday Baby & Toddler Clothes',
        excerpt:
            'A simple guide to sizing and relaxed fits for babies and toddlers aged 0–5.',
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
        title: 'Putting Together a Thoughtful Baby or Toddler Gift',
        excerpt:
            'Our favorite combinations for a useful and beautiful gift for a baby or toddler.',
        date: 'June 5, 2026',
        image: asset('stitch-sets.jpg'),
    },
];
