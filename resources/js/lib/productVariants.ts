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
