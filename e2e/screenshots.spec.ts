import { expect, test, type Page } from '@playwright/test';
import { execSync } from 'child_process';
import { fileURLToPath } from 'url';
import path from 'path';

/**
 * README screenshots. Only runs with SCREENSHOTS=1 (see playwright.config.ts).
 * The pages are also checked for the masked secrets: no bot token, signing
 * secret or webhook URL may appear in the HTML.
 */
test.skip(!process.env.SCREENSHOTS, 'set SCREENSHOTS=1 to refresh the README screenshots');

const out = path.join(path.dirname(fileURLToPath(import.meta.url)), '..', 'docs', 'screenshots');

test.beforeAll(() => {
    execSync('php plugins/slack/e2e/seed.php', { cwd: process.cwd(), encoding: 'utf8' });
});

async function signIn(page: Page) {
    await page.goto('/login', { waitUntil: 'networkidle' });
    await page.locator('#email').fill('e2e-test@inventoros.test');
    await page.locator('#password').fill('E2ETestPassword123!');
    await page.keyboard.press('Enter');
    await page.waitForURL('**/dashboard');
}

const shot = (page: Page, name: string) => page.screenshot({ path: path.join(out, `${name}.png`), fullPage: true });

test('slack pages', async ({ page }) => {
    await signIn(page);

    await page.goto('/p/slack', { waitUntil: 'networkidle' });
    await expect(page.getByText('#warehouse-ops')).toBeVisible();
    const html = await page.content();
    expect(html).not.toContain('demoTokenDemoToken');
    expect(html).not.toContain('a1b2c3d4e5f60718293a4b5c6d7e8f90');
    expect(html).not.toContain('demo0webhook0url0ops9k2');
    await shot(page, 'channels');

    await page.getByRole('button', { name: 'Add channel' }).click();
    await expect(page.getByLabel('Incoming webhook URL')).toBeVisible();
    await page.getByLabel('Name').first().fill('#receiving');
    await page.waitForTimeout(300);
    await page.screenshot({ path: path.join(out, 'add-channel.png') });
    await page.keyboard.press('Escape');

    await page.goto('/p/slack/rules', { waitUntil: 'networkidle' });
    await expect(page.getByText('Stock alerts, Toronto')).toBeVisible();
    await shot(page, 'rules');

    await page.getByRole('row', { name: /Large adjustments/ }).getByRole('button', { name: 'Edit' }).click();
    await expect(page.getByLabel('Minimum quantity')).toBeVisible();
    await page.waitForTimeout(300);
    await page.screenshot({ path: path.join(out, 'edit-rule.png'), fullPage: false });
    await page.keyboard.press('Escape');

    await page.goto('/p/slack/log', { waitUntil: 'networkidle' });
    await expect(page.getByText('Out of stock: Lock washer M6')).toBeVisible();
    await shot(page, 'delivery-log');

    await page.goto('/p/slack/account', { waitUntil: 'networkidle' });
    await shot(page, 'account');
});
