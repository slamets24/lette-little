import assert from 'node:assert/strict';
import { test } from 'node:test';
import { whatsappProofUrl } from '../../resources/js/lib/whatsappProofUrl.ts';

test('encodes the order details in the WhatsApp message', () => {
    const url = new URL(
        whatsappProofUrl('628123456789', 'A&B 123', 'Rp 1.000')!,
    );
    assert.equal(url.origin + url.pathname, 'https://wa.me/628123456789');
    assert.equal(
        url.searchParams.get('text'),
        'Hi Lette Little, here is my payment proof for order A&B 123 (Rp 1.000).',
    );
});
test('does not create a link for an empty number', () => {
    assert.equal(whatsappProofUrl('', 'A', 'Rp 1'), null);
});
