import { expect, test, type Page } from '@playwright/test';
import { execSync } from 'child_process';

/**
 * The forms work in a real browser: add a webhook channel, add a rule with a
 * filter and quiet hours, turn it off, and open the log. Nothing is sent to
 * Slack (no event fires; test messages are not clicked).
 */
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

test('add a channel and a rule from the pages', async ({ page }) => {
    await signIn(page);

    await page.goto('/p/slack', { waitUntil: 'networkidle' });
    await page.getByRole('button', { name: 'Add channel' }).click();
    await page.locator('#slack-channel-name').fill('#receiving');
    await page.locator('#slack-channel-url').fill('https://hooks.slack.com/services/T024BE7LD/B07REC0001/receivingreceivingrecv');
    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page.getByRole('cell', { name: /#receiving/ })).toBeVisible();
    await expect(page.locator('body')).not.toContainText('receivingreceivingrecv');

    // A non-Slack URL is refused with a message.
    await page.getByRole('button', { name: 'Add channel' }).click();
    await page.locator('#slack-channel-name').fill('Bad');
    await page.locator('#slack-channel-url').fill('https://example.com/services/T1/B1/abc');
    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page.getByText('Use an incoming webhook URL from Slack')).toBeVisible();
    await page.keyboard.press('Escape');

    await page.goto('/p/slack/rules', { waitUntil: 'networkidle' });
    await page.getByRole('button', { name: 'Add rule' }).click();
    await page.locator('#slack-rule-name').fill('Receiving alerts');
    await page.locator('#slack-rule-channel').selectOption({ label: '#receiving' });
    await page.getByLabel('Purchase order received').check();
    await page.getByLabel('Stock adjusted').check();
    await page.locator('#slack-rule-qty').fill('25');
    await page.locator('#slack-rule-quiet-from').fill('21:00');
    await page.locator('#slack-rule-quiet-to').fill('06:30');
    await page.locator('#slack-rule-digest').selectOption('hourly');
    await page.getByRole('button', { name: 'Save' }).click();

    const row = page.getByRole('row', { name: /Receiving alerts/ });
    await expect(row).toContainText('Minimum quantity 25');
    await expect(row).toContainText('Hourly digest, quiet 21:00 to 06:30');

    await row.getByRole('button', { name: 'Turn off' }).click();
    await expect(page.getByRole('row', { name: /Receiving alerts/ })).toContainText('Off');

    await page.goto('/p/slack/log', { waitUntil: 'networkidle' });
    await page.getByRole('button', { name: /^Failed/ }).click();
    await expect(page.getByText('Out of stock: Lock washer M6')).toBeVisible();
    await expect(page.getByText('Low stock: Hex bolt M8')).toHaveCount(0);
});
