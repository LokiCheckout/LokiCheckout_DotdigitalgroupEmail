import {Field, PaymentMethod, PlaceOrderButton, ShippingMethod, SuccessPage} from '@loki-checkout/checkout-objects';
import {setupCheckout} from '@loki/setup-checkout';
import {expect, test} from '@loki/test';
import merge from '@loki/util/merge';
import {execFileSync} from 'node:child_process';
import {randomUUID} from 'node:crypto';
import config, {EMAIL_CAPTURE_URL, EMAIL_SELECTOR, themes, withTheme} from './config/config';

const email = 'dotdigital@example.com';

const getActiveQuoteEmails = (...emails: string[]): string[] => {
    const root = process.env.MAGENTO_ROOT || '/tmp/magento';
    const script = 'vendor/loki-checkout/magento2-dotdigitalgroup-email/Test/Playwright/helpers/quote-emails.php';
    const container = process.env.PHP_CONTAINER;
    const output = container
        ? execFileSync('docker', ['exec', '-u', 'root', '-w', root, container, 'php', script, ...emails], {encoding: 'utf8'})
        : execFileSync('php', [script, ...emails], {cwd: root, encoding: 'utf8'});

    return JSON.parse(output);
};

test.describe('LokiCheckout_DotdigitalgroupEmail', () => {
    for (const theme of themes) {
        test(`should not throw Dotdigital JavaScript errors (${theme.name})`, async ({page, context}) => {
            const errors: string[] = [];
            page.on('pageerror', error => errors.push(`${error.message} ${error.stack ?? ''}`));

            await setupCheckout(page, context, withTheme(config, theme));
            await new Field(page, 'customer.email').fill(email);

            expect(errors.filter(error => /dotdigital|emailcapture/i.test(error))).toEqual([]);
        });

        test(`should configure email capture for the Loki email field (${theme.name})`, async ({page, context}) => {
            await setupCheckout(page, context, withTheme(config, theme));

            const captureConfig = page.locator('#dotdigital-email-capture-config');
            await expect(captureConfig).toHaveCount(1);

            const data = JSON.parse(await captureConfig.textContent() ?? '{}');
            expect(data.layout).toBe('checkout_index_index');
            expect(data.layout_postable).toContain('checkout_index_index');
            expect(data.layout_identifiers.checkout_index_index).toContain(EMAIL_SELECTOR);
            expect(data.capture_url).toContain(EMAIL_CAPTURE_URL);
        });

        test(`should post the email address to Dotdigital (${theme.name})`, async ({page, context}) => {
            await setupCheckout(page, context, withTheme(config, theme));

            const requestPromise = page.waitForRequest(request =>
                request.url().includes(EMAIL_CAPTURE_URL) && request.method() === 'POST'
            );
            await new Field(page, 'customer.email').fill(email);

            const request = await requestPromise;
            expect(new URLSearchParams(request.postData() ?? '').get('email')).toBe(email);

            const response = await request.response();
            expect(response?.status()).toBe(200);
        });

        test(`should keep the corrected email address on the abandoned quote (${theme.name})`, async ({page, context}) => {
            const id = randomUUID();
            const firstEmail = `dotdigital-first-${id}@example.com`;
            const correctedEmail = `dotdigital-corrected-${id}@example.com`;

            const captureResponse = (expectedEmail: string) => page.waitForResponse(response =>
                response.url().includes(EMAIL_CAPTURE_URL)
                && response.request().method() === 'POST'
                && new URLSearchParams(response.request().postData() ?? '').get('email') === expectedEmail
            );

            await setupCheckout(page, context, withTheme(config, theme));

            const emailField = new Field(page, 'customer.email');
            const firstResponse = captureResponse(firstEmail);
            await emailField.fill(firstEmail);
            expect((await firstResponse).status()).toBe(200);

            const correctedResponse = captureResponse(correctedEmail);
            await emailField.fill(correctedEmail);
            expect((await correctedResponse).status()).toBe(200);

            await page.goto('/');

            await expect.poll(() => getActiveQuoteEmails(firstEmail, correctedEmail)).toEqual([correctedEmail]);
        });

        test(`should not post the email address when email capture is disabled (${theme.name})`, async ({page, context}) => {
            const captureRequests: string[] = [];
            page.on('request', request => {
                if (request.url().includes(EMAIL_CAPTURE_URL)) {
                    captureRequests.push(request.url());
                }
            });

            const disabledConfig = merge(config, {
                config: {'connector_configuration/abandoned_carts/email_capture': 0},
            });
            await setupCheckout(page, context, withTheme(disabledConfig, theme));
            await new Field(page, 'customer.email').fill(email);
            await page.waitForTimeout(1000);

            expect(captureRequests).toEqual([]);
        });

        test(`should allow me to checkout completely (${theme.name})`, async ({page, context}) => {
            await setupCheckout(page, context, withTheme(config, theme));

            const fields = {
                'customer.email': email,
                'shipping.firstname': 'Jane',
                'shipping.lastname': 'Doe',
                'shipping.city': 'Baarn',
                'shipping.street0': 'Amalialaan',
                'shipping.street1': '126',
                'shipping.telephone': '0123456789',
            };

            for (const [fieldName, fieldValue] of Object.entries(fields)) {
                const field = new Field(page, fieldName);
                await field.fill(fieldValue);
                await field.expectValue(fieldValue);
            }

            await new ShippingMethod(page, 'flatrate_flatrate').select();
            await new PaymentMethod(page, 'checkmo').select();
            await new PlaceOrderButton(page).click();

            await new SuccessPage(page).expectToBeLoaded();
        });
    }
});
