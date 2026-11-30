import coreConfig from '@loki-checkout/config';
import merge from '@loki/util/merge';

export type Theme = {
    name: string;
    theme: string;
};

export const themes: Theme[] = [
    {name: 'Luma', theme: 'Magento/luma'},
    {name: 'Hyvä', theme: 'Hyva/default-csp'},
];

export const withTheme = (config: any, theme: Theme) => merge(config, {theme: theme.theme});

export const EMAIL_SELECTOR = '#loki-checkout-customer-customer-email-field';
export const EMAIL_CAPTURE_URL = 'connector/ajax/emailcapture';

export default merge(coreConfig, {
    modules: [
        'LokiCheckout_DotdigitalgroupEmail',
    ],
    config: {
        'checkout/options/guest_checkout': 1,
        'carriers/flatrate/active': 1,
        'payment/checkmo/active': 1,
        'connector_configuration/abandoned_carts/email_capture': 1,
    }
});
