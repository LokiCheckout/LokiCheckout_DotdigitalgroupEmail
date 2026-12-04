import {Field} from '@loki-checkout/checkout-objects';
import {setupCheckout} from '@loki/setup-checkout';
import {expect, test} from '@loki/test';
import merge from '@loki/util/merge';
import config, {
    EMAIL_CAPTURE_CONFIG,
    EMAIL_CAPTURE_URL,
    TRACKING_PROFILE_CONFIG,
    TRACKING_PROFILE_ID,
    themes,
    withTheme,
} from './config/config';

const email = 'dotdigital-tracking@example.com';
const TAG_SCRIPT = '**/ddgtag.js';
const TAG_STUB = 'window.ddg = {configuration: (config) => (window.__ddgConfiguration = config, true), identify: (data) => (window.__ddgIdentified = window.__ddgIdentified || []).push(data)};';

const trackingConfig = (trackingProfileId: string) => merge(config, {
    config: {
        [EMAIL_CAPTURE_CONFIG]: 0,
        [TRACKING_PROFILE_CONFIG]: trackingProfileId,
    },
});

test.describe('LokiCheckout_DotdigitalgroupEmail web behaviour tracking', () => {
    for (const theme of themes) {
        test(`should load the tracking tag and identify the email when tracking is enabled (${theme.name})`, async ({page, context}) => {
            const tagRequests: string[] = [];
            await page.route(TAG_SCRIPT, async route => {
                tagRequests.push(route.request().url());
                await route.fulfill({contentType: 'application/javascript', body: TAG_STUB});
            });

            const captureRequests: string[] = [];
            page.on('request', request => {
                if (request.url().includes(EMAIL_CAPTURE_URL)) {
                    captureRequests.push(request.url());
                }
            });

            await setupCheckout(page, context, withTheme(trackingConfig(TRACKING_PROFILE_ID), theme));

            await expect.poll(() => tagRequests.length).toBe(1);
            expect(tagRequests[0]).toContain('.ddlnk.net/' + TRACKING_PROFILE_ID + '/ddgtag.js');

            await expect.poll(() => page.evaluate(() => (window as any).__ddgConfiguration?.personalization?.sessionId ?? ''))
                .toMatch(/^\w{8,}$/);

            await new Field(page, 'customer.email').fill(email);

            await expect.poll(() => page.evaluate(() => (window as any).__ddgIdentified ?? []))
                .toContainEqual({email});
            expect(tagRequests).toHaveLength(1);
            expect(captureRequests).toEqual([]);
        });

        test(`should not load the tracking tag when tracking is disabled (${theme.name})`, async ({page, context}) => {
            const tagRequests: string[] = [];
            await page.route(TAG_SCRIPT, async route => {
                tagRequests.push(route.request().url());
                await route.fulfill({contentType: 'application/javascript', body: TAG_STUB});
            });

            await setupCheckout(page, context, withTheme(trackingConfig(''), theme));
            await new Field(page, 'customer.email').fill(email);
            await page.waitForTimeout(1000);

            expect(tagRequests).toEqual([]);
            expect(await page.evaluate(() => (window as any).__ddgIdentified ?? [])).toEqual([]);
        });
    }
});
