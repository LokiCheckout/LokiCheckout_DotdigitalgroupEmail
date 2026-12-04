<?php declare(strict_types=1);

namespace LokiCheckout\DotdigitalgroupEmail\Test\Integration;

use LokiCheckout\DotdigitalgroupEmail\Plugin\CartSectionMaskedQuoteIdPlugin;
use Magento\Checkout\CustomerData\Cart;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Quote\Model\ResourceModel\Quote\QuoteIdMask as QuoteIdMaskResource;
use Magento\Quote\Test\Fixture\GuestCart;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DataFixtureStorageManager;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
#[DbIsolation(true)]
class CartSectionTest extends TestCase
{
    public function testPluginIsRegisteredInFrontend(): void
    {
        $plugins = Bootstrap::getObjectManager()
            ->get(\Magento\Framework\ObjectManager\Config\Reader\Dom::class)
            ->read('frontend')[Cart::class]['plugins'] ?? [];

        $this->assertSame(
            CartSectionMaskedQuoteIdPlugin::class,
            $plugins['loki_checkout_dotdigitalgroup_email_masked_quote_id']['instance'] ?? null
        );
    }

    #[ConfigFixture(CartSectionMaskedQuoteIdPlugin::TRACKING_PROFILE_ID_PATH, 'loki-test-profile', 'store', 'default')]
    #[DataFixture(GuestCart::class, as: 'cart')]
    public function testCartSectionContainsMaskedQuoteIdWhenTrackingIsEnabled(): void
    {
        $quoteId = $this->loadCartIntoSession();

        $sectionData = Bootstrap::getObjectManager()->create(Cart::class)->getSectionData();

        $this->assertNotEmpty($sectionData['masked_quote_id'] ?? null);
        $this->assertSame(
            Bootstrap::getObjectManager()->get(QuoteIdMaskResource::class)->getMaskedQuoteId($quoteId),
            $sectionData['masked_quote_id']
        );
    }

    #[ConfigFixture(CartSectionMaskedQuoteIdPlugin::TRACKING_PROFILE_ID_PATH, '', 'store', 'default')]
    #[DataFixture(GuestCart::class, as: 'cart')]
    public function testCartSectionHasNoMaskedQuoteIdWhenTrackingIsDisabled(): void
    {
        $this->loadCartIntoSession();

        $sectionData = Bootstrap::getObjectManager()->create(Cart::class)->getSectionData();

        $this->assertArrayNotHasKey('masked_quote_id', $sectionData);
    }

    private function loadCartIntoSession(): int
    {
        $quoteId = (int)DataFixtureStorageManager::getStorage()->get('cart')->getId();
        Bootstrap::getObjectManager()->get(CheckoutSession::class)->setQuoteId($quoteId);

        return $quoteId;
    }
}
