import assert from 'node:assert/strict';
import { test } from 'node:test';
import { copyText } from '../../resources/js/lib/copyText.ts';

test('copies text when clipboard succeeds', async () => {
    let written = '';
    assert.equal(
        await copyText('account', {
            writeText: async (value: string) => {
                written = value;
            },
        }),
        true,
    );
    assert.equal(written, 'account');
});
test('reports rejection and unavailable clipboard', async () => {
    assert.equal(
        await copyText('account', {
            writeText: async () => {
                throw new Error('denied');
            },
        }),
        false,
    );
    assert.equal(await copyText('account', undefined), false);
});
