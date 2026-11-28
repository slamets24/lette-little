import assert from 'node:assert/strict';
import { mkdirSync } from 'node:fs';
import { resolve } from 'node:path';
import { pathToFileURL } from 'node:url';

const playwright = process.env.PLAYWRIGHT_PATH
    ? pathToFileURL(resolve(process.env.PLAYWRIGHT_PATH, 'index.mjs')).href
    : 'playwright';
const { chromium } = await import(playwright);
const base = process.env.QA_BASE || 'http://127.0.0.1:8853';
const browserPath = process.env.CHROME_PATH;

(async () => {
    mkdirSync('reports/auth-errors', { recursive: true });
    const browser = await chromium.launch({
        headless: true,
        ...(browserPath && { executablePath: browserPath }),
    });

    for (const [name, viewport] of Object.entries({
        desktop: { width: 1440, height: 900 },
        mobile: { width: 390, height: 844 },
    })) {
        const page = await browser.newPage({
            viewport,
            isMobile: name === 'mobile',
            hasTouch: name === 'mobile',
        });
        await page.goto(`${base}/login`);
        await page.locator('#email').fill('unknown@example.test');
        await page.locator('#password').fill('WrongPassword123!');
        await page.locator('button[type=submit]').click();
        await page.locator('#email[aria-invalid=true]').waitFor();
        assert.equal(
            await page.evaluate(() => document.activeElement?.id),
            'email',
        );
        await page.screenshot({
            path: `reports/auth-errors/login-${name}.png`,
        });
        await page.goto(`${base}/register`);
        await page.locator('#name').fill('QA Duplicate');
        await page.locator('#email').fill('qa52.customer@example.test');
        await page.locator('#password').fill('Password123!x');
        await page.locator('#password_confirmation').fill('Password123!x');
        await page.locator('button[type=submit]').click();
        await page.locator('#email[aria-invalid=true]').waitFor();
        assert.equal(
            await page.evaluate(() => document.activeElement?.id),
            'email',
        );
        await page.screenshot({
            path: `reports/auth-errors/register-${name}.png`,
        });
        await page.goto(`${base}/login`);
        await page.locator('#email').fill('qa52.otp@example.test');
        await page.locator('#password').fill('Password123!x');
        await Promise.all([
            page.waitForURL('**/two-factor-challenge'),
            page.locator('button[type=submit]').click(),
        ]);
        await page.locator('#otp').fill('000000');
        await page.locator('button[type=submit]').click();
        await page.locator('#otp[aria-invalid=true]').waitFor();
        await page.waitForFunction(() => document.activeElement?.id === 'otp');
        assert.equal(
            await page.locator('#otp').getAttribute('aria-describedby'),
            'otp-error',
        );
        assert.ok(await page.locator('#otp-error[role=alert]').isVisible());
        await page.screenshot({ path: `reports/auth-errors/otp-${name}.png` });
        await page.close();
    }

    await browser.close();
})().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
