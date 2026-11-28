export function whatsappProofUrl(
    number: string,
    order: string,
    total: string,
): string | null {
    if (!number) {
        return null;
    }

    const message = `Hi Lette Little, here is my payment proof for order ${order} (${total}).`;

    return `https://wa.me/${number}?text=${encodeURIComponent(message)}`;
}
