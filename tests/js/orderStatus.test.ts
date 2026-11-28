import assert from 'node:assert/strict';
import { describe, it } from 'node:test';
import {
    isAwaitingPayment,
    orderStatusBadge,
    paymentStatusBadge,
} from '../../resources/js/lib/orderStatus.ts';

describe('orderStatusBadge', () => {
    it('uses amber for orders waiting for payment', () => {
        assert.deepEqual(orderStatusBadge('pending_payment'), {
            label: 'Waiting for payment',
            tone: 'waiting',
        });
    });

    it('uses green for paid, blue for shipped and red for cancelled', () => {
        assert.equal(orderStatusBadge('paid').tone, 'paid');
        assert.equal(orderStatusBadge('shipped').tone, 'shipping');
        assert.equal(orderStatusBadge('cancelled').tone, 'cancelled');
    });

    it('falls back to a readable neutral label for unknown statuses', () => {
        assert.deepEqual(orderStatusBadge('on_hold'), {
            label: 'On hold',
            tone: 'neutral',
        });
        assert.equal(orderStatusBadge(null).label, 'Waiting');
    });
});

describe('paymentStatusBadge', () => {
    it('maps every payment status', () => {
        assert.equal(paymentStatusBadge('pending').tone, 'waiting');
        assert.equal(paymentStatusBadge('completed').label, 'Paid');
        assert.equal(paymentStatusBadge('failed').tone, 'cancelled');
        assert.equal(paymentStatusBadge('refunded').tone, 'neutral');
    });
});

describe('isAwaitingPayment', () => {
    it('is true only while both the order and the payment are pending', () => {
        assert.equal(isAwaitingPayment('pending_payment', 'pending'), true);
        assert.equal(isAwaitingPayment('paid', 'completed'), false);
        assert.equal(isAwaitingPayment('pending_payment', 'failed'), false);
    });
});
