import assert from 'node:assert/strict';
import { describe, it } from 'node:test';
import {
    colorOptions,
    initialVariantId,
    isSoldOut,
    stockMessage,
    variantIdForColor,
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

const variant = (id: number, color: string, size: string, stock: number) => ({
    id,
    color,
    color_hex: null,
    size,
    stock,
    is_available: stock > 0,
});

const ivoryAndClay = [
    variant(1, 'Ivory', '0-3M', 6),
    variant(2, 'Ivory', '6-9M', 0),
    variant(3, 'Clay', '0-3M', 0),
    variant(4, 'Clay', '6-9M', 2),
];

describe('colorOptions', () => {
    it('lists each colour once and marks it available when any size is', () => {
        assert.deepEqual(colorOptions(ivoryAndClay), [
            { color: 'Ivory', hex: null, isAvailable: true },
            { color: 'Clay', hex: null, isAvailable: true },
        ]);
    });

    it('marks a colour unavailable when all of its sizes are sold out', () => {
        const options = colorOptions([
            variant(1, 'Mist', '0-3M', 0),
            variant(2, 'Mist', '3-6M', 0),
        ]);

        assert.equal(options[0].isAvailable, false);
    });
});

describe('variantIdForColor', () => {
    it('keeps the current size when the new colour has it in stock', () => {
        assert.equal(variantIdForColor(ivoryAndClay, 'Ivory', '0-3M'), 1);
    });

    it('falls back to the first size in stock for the new colour', () => {
        assert.equal(variantIdForColor(ivoryAndClay, 'Clay', '0-3M'), 4);
    });

    it('selects nothing when the colour is sold out', () => {
        const mist = [variant(5, 'Mist', '0-3M', 0)];

        assert.equal(variantIdForColor(mist, 'Mist', '0-3M'), null);
    });
});

describe('stockMessage', () => {
    it('reports a product sold out in every size', () => {
        assert.deepEqual(stockMessage(null, true), {
            text: 'Sold out in all sizes.',
            tone: 'out',
        });
    });

    it('asks for a size when nothing is selected', () => {
        assert.equal(stockMessage(null, false).tone, 'none');
    });

    it('warns when only a few pieces are left', () => {
        assert.deepEqual(stockMessage({ size: '6-9M', stock: 2 }, false), {
            text: 'Only 2 left in 6-9M',
            tone: 'low',
        });
    });

    it('shows the stock count for the selected size', () => {
        assert.equal(
            stockMessage({ size: '0-3M', stock: 6 }, false).text,
            'In stock · 6 left in 0-3M',
        );
    });
});
