export type StatusTone =
    | 'waiting'
    | 'paid'
    | 'shipping'
    | 'cancelled'
    | 'neutral';

export type StatusBadgeInfo = {
    label: string;
    tone: StatusTone;
};

const ORDER_STATUSES: Record<string, StatusBadgeInfo> = {
    draft: { label: 'Draft', tone: 'neutral' },
    pending_payment: { label: 'Waiting for payment', tone: 'waiting' },
    paid: { label: 'Paid', tone: 'paid' },
    packed: { label: 'Being packed', tone: 'shipping' },
    shipped: { label: 'Shipped', tone: 'shipping' },
    completed: { label: 'Completed', tone: 'paid' },
    cancelled: { label: 'Cancelled', tone: 'cancelled' },
};

const PAYMENT_STATUSES: Record<string, StatusBadgeInfo> = {
    pending: { label: 'Waiting for payment', tone: 'waiting' },
    completed: { label: 'Paid', tone: 'paid' },
    failed: { label: 'Payment failed', tone: 'cancelled' },
    refunded: { label: 'Refunded', tone: 'neutral' },
};

function fallback(status: string | null): StatusBadgeInfo {
    if (!status) {
        return { label: 'Waiting', tone: 'neutral' };
    }

    const label = status.replaceAll('_', ' ');

    return {
        label: label.charAt(0).toUpperCase() + label.slice(1),
        tone: 'neutral',
    };
}

/**
 * Badge label and colour for an order status (App\Enums\OrderStatus).
 */
export function orderStatusBadge(status: string | null): StatusBadgeInfo {
    return (status && ORDER_STATUSES[status]) || fallback(status);
}

/**
 * Badge label and colour for a payment status (App\Enums\PaymentStatus).
 */
export function paymentStatusBadge(status: string | null): StatusBadgeInfo {
    return (status && PAYMENT_STATUSES[status]) || fallback(status);
}

/**
 * Whether the order still needs the customer to pay, in which case the
 * payment badge already says so and the order badge would repeat it.
 */
export function isAwaitingPayment(
    orderStatus: string,
    paymentStatus: string | null,
): boolean {
    return orderStatus === 'pending_payment' && paymentStatus === 'pending';
}
