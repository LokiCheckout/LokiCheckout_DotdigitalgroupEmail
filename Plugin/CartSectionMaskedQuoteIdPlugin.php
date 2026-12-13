<?php declare(strict_types=1);

namespace LokiCheckout\DotdigitalgroupEmail\Plugin;

use Magento\Checkout\CustomerData\Cart;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Quote\Model\QuoteIdMaskFactory;
use Magento\Quote\Model\ResourceModel\Quote\QuoteIdMask as QuoteIdMaskResource;
use Magento\Store\Model\ScopeInterface;

class CartSectionMaskedQuoteIdPlugin
{
    public const TRACKING_PROFILE_ID_PATH = 'connector_configuration/tracking/tracking_profile_id';

    /**
     * @param CheckoutSession $checkoutSession
     * @param ScopeConfigInterface $scopeConfig
     * @param QuoteIdMaskFactory $quoteIdMaskFactory
     * @param QuoteIdMaskResource $quoteIdMaskResource
     */
    public function __construct(
        private readonly CheckoutSession $checkoutSession,
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly QuoteIdMaskFactory $quoteIdMaskFactory,
        private readonly QuoteIdMaskResource $quoteIdMaskResource
    ) {
    }

    /**
     * Add the masked quote ID that the Dotdigital tracking configuration needs to the cart section
     *
     * @param Cart $subject
     * @param array $result
     * @return array
     */
    public function afterGetSectionData(Cart $subject, array $result): array
    {
        if (empty($this->scopeConfig->getValue(self::TRACKING_PROFILE_ID_PATH, ScopeInterface::SCOPE_STORE))) {
            return $result;
        }

        $quoteId = (int)$this->checkoutSession->getQuoteId();
        if ($quoteId < 1) {
            return $result;
        }

        $quote = $this->checkoutSession->getQuote();
        if ((int)$quote->getId() !== $quoteId || $quote->getCustomerId()) {
            return $result;
        }

        $result['masked_quote_id'] = $this->getMaskedQuoteId($quoteId);

        return $result;
    }

    /**
     * Get the masked ID of a quote, creating it when it does not exist yet
     *
     * @param int $quoteId
     * @return string
     */
    private function getMaskedQuoteId(int $quoteId): string
    {
        $maskedQuoteId = $this->quoteIdMaskResource->getMaskedQuoteId($quoteId);
        if (!empty($maskedQuoteId)) {
            return $maskedQuoteId;
        }

        $quoteIdMask = $this->quoteIdMaskFactory->create();
        $quoteIdMask->setQuoteId($quoteId);
        $this->quoteIdMaskResource->save($quoteIdMask);

        return (string)$quoteIdMask->getMaskedId();
    }
}
