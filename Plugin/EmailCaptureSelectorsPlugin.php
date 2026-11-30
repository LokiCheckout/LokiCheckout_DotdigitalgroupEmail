<?php declare(strict_types=1);

namespace LokiCheckout\DotdigitalgroupEmail\Plugin;

use Dotdigitalgroup\Email\ViewModel\DotdigitalEmailCaptureView;

class EmailCaptureSelectorsPlugin
{
    public const CHECKOUT_LAYOUT = 'checkout_index_index';
    public const EMAIL_SELECTOR = '#loki-checkout-customer-customer-email-field';

    /**
     * Add the Loki Checkout email field to the email capture selectors of the checkout
     *
     * @param DotdigitalEmailCaptureView $subject
     * @param mixed $result
     * @return array
     */
    public function afterGetLayoutIdentifiers(DotdigitalEmailCaptureView $subject, mixed $result): array
    {
        if (false === is_array($result)) {
            $result = [];
        }

        $selectors = $result[self::CHECKOUT_LAYOUT] ?? [];
        if (is_string($selectors) && $selectors !== '') {
            $selectors = [$selectors];
        }

        if (false === is_array($selectors)) {
            $selectors = [];
        }

        if (false === in_array(self::EMAIL_SELECTOR, $selectors, true)) {
            $selectors[] = self::EMAIL_SELECTOR;
        }

        $result[self::CHECKOUT_LAYOUT] = array_values($selectors);

        return $result;
    }
}
