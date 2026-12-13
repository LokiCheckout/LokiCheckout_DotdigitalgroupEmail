import coreConfig from '@loki-checkout/config';
import merge from '@loki/util/merge';

const allThemes = {
    luma: {name: 'Luma', theme: 'Magento/luma'},
    hyva: {name: 'Hyvä', theme: 'Hyva/default-csp'},
};

export type Theme = typeof allThemes[keyof typeof allThemes];

const ciTheme = process.env.PLAYWRIGHT_THEME?.trim();
export const themes = Object.entries(allThemes)
    .filter(([name]) => !ciTheme || name === ciTheme)
    .map(([, theme]) => theme);

export const withTheme = (config: any, theme: Theme) => merge(config, {theme: theme.theme});

export const EMAIL_SELECTOR = '#loki-checkout-customer-customer-email-field';
export const EMAIL_CAPTURE_URL = 'connector/ajax/emailcapture';
export const EMAIL_CAPTURE_CONFIG = 'connector_configuration/abandoned_carts/email_capture';
export const TRACKING_PROFILE_CONFIG = 'connector_configuration/tracking/tracking_profile_id';
export const TRACKING_PROFILE_ID = 'loki-test-profile';

export default merge(coreConfig, {
    modules: [
        'LokiCheckout_DotdigitalgroupEmail',
    ],
    config: {
        'checkout/options/guest_checkout': 1,
        'carriers/flatrate/active': 1,
        'payment/checkmo/active': 1,
        [EMAIL_CAPTURE_CONFIG]: 1,
        [TRACKING_PROFILE_CONFIG]: '',
    }
});
