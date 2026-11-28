import assert from 'node:assert/strict';
import { describe, it } from 'node:test';
import {
    initialVariantId,
    isSoldOut,
} from '../../resources/js/lib/productVariants.ts';

const soldOut = [
    { id: 1, is_available: false },
    { id: 2, is_available: false },
];
const partlyAvailable = [
    { id: 1, is_available: false },
    { id: 2, is_available: true },
];

describe('initialVariantId', () => {
    it('selects the first variant that can be bought', () => {
        assert.equal(initialVariantId(partlyAvailable), 2);
    });

    it('selects nothing when every variant is sold out', () => {
        assert.equal(initialVariantId(soldOut), null);
    });

    it('selects nothing when the product has no variants', () => {
        assert.equal(initialVariantId([]), null);
    });
});

describe('isSoldOut', () => {
    it('is true when no variant can be bought', () => {
        assert.equal(isSoldOut(soldOut), true);
        assert.equal(isSoldOut([]), true);
    });

    it('is false when at least one variant can be bought', () => {
        assert.equal(isSoldOut(partlyAvailable), false);
    });
});
