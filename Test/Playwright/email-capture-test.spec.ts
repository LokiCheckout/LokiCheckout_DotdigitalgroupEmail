import {Field, PaymentMethod, PlaceOrderButton, ShippingMethod, SuccessPage} from '@loki-checkout/checkout-objects';
import {setupCheckout} from '@loki/setup-checkout';
import {expect, test} from '@loki/test';
import merge from '@loki/util/merge';
import config, {EMAIL_CAPTURE_URL, EMAIL_SELECTOR, themes, withTheme} from './config/config';

const email = 'dotdigital@example.com';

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
