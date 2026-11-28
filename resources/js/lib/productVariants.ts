export type VariantAvailability = {
    id: number;
    is_available: boolean;
};

/**
 * The variant to preselect on a product page: the first one that can be
 * bought, or none at all when every size is sold out.
 */
export function initialVariantId(
    variants: readonly VariantAvailability[],
): number | null {
    return variants.find((variant) => variant.is_available)?.id ?? null;
}

export function isSoldOut(variants: readonly VariantAvailability[]): boolean {
    return !variants.some((variant) => variant.is_available);
}

export type ProductOptionVariant = VariantAvailability & {
    color: string;
    color_hex: string | null;
    size: string;
    stock: number;
};

export type ColorOption = {
    color: string;
    hex: string | null;
    isAvailable: boolean;
};

export type StockTone = 'ok' | 'low' | 'out' | 'none';

const LOW_STOCK_THRESHOLD = 3;

/**
 * One entry per colour, in the order the variants arrive. A colour counts
 * as available when at least one of its sizes can be bought.
 */
export function colorOptions(
    variants: readonly ProductOptionVariant[],
): ColorOption[] {
    const options = new Map<string, ColorOption>();

    for (const variant of variants) {
        const option = options.get(variant.color);

        if (option) {
            option.isAvailable ||= variant.is_available;
            continue;
        }

        options.set(variant.color, {
            color: variant.color,
            hex: variant.color_hex,
            isAvailable: variant.is_available,
        });
    }

    return [...options.values()];
}

export function variantsForColor<T extends ProductOptionVariant>(
    variants: readonly T[],
    color: string | null,
): T[] {
    return variants.filter((variant) => variant.color === color);
}

/**
 * The variant to select after switching colour: the same size when it can
 * be bought in the new colour, otherwise the colour's first available size.
 */
export function variantIdForColor(
    variants: readonly ProductOptionVariant[],
    color: string,
    preferredSize: string | null,
): number | null {
    const available = variantsForColor(variants, color).filter(
        (variant) => variant.is_available,
    );

    return (
        available.find((variant) => variant.size === preferredSize)?.id ??
        available[0]?.id ??
        null
    );
}

export function stockMessage(
    variant: Pick<ProductOptionVariant, 'size' | 'stock'> | null,
    soldOut: boolean,
): { text: string; tone: StockTone } {
    if (soldOut) {
        return { text: 'Sold out in all sizes.', tone: 'out' };
    }

    if (!variant) {
        return { text: 'Choose a size.', tone: 'none' };
    }

    if (variant.stock <= LOW_STOCK_THRESHOLD) {
        return {
            text: `Only ${variant.stock} left in ${variant.size}`,
            tone: 'low',
        };
    }

    return {
        text: `In stock · ${variant.stock} left in ${variant.size}`,
        tone: 'ok',
    };
}
