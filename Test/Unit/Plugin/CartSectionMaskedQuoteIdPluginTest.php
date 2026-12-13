<?php declare(strict_types=1);

namespace LokiCheckout\DotdigitalgroupEmail\Test\Unit\Plugin;

use LokiCheckout\DotdigitalgroupEmail\Plugin\CartSectionMaskedQuoteIdPlugin;
use Magento\Checkout\CustomerData\Cart;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\QuoteIdMask;
use Magento\Quote\Model\QuoteIdMaskFactory;
use Magento\Quote\Model\ResourceModel\Quote\QuoteIdMask as QuoteIdMaskResource;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Stub/QuoteIdMaskFactory.php';

class CartSectionMaskedQuoteIdPluginTest extends TestCase
{
    private const SECTION = ['summary_count' => 1];

    private CheckoutSession&MockObject $checkoutSession;
    private ScopeConfigInterface&MockObject $scopeConfig;
    private QuoteIdMaskFactory&MockObject $quoteIdMaskFactory;
    private QuoteIdMaskResource&MockObject $quoteIdMaskResource;

    protected function setUp(): void
    {
        $this->checkoutSession = $this->createMock(CheckoutSession::class);
        $this->scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $this->quoteIdMaskFactory = $this->createMock(QuoteIdMaskFactory::class);
        $this->quoteIdMaskResource = $this->createMock(QuoteIdMaskResource::class);
    }

    public function testSectionIsUnchangedWhenTrackingIsDisabled(): void
    {
        $this->scopeConfig->method('getValue')->willReturn(null);
        $this->checkoutSession->expects($this->never())->method('getQuoteId');

        $this->assertSame(self::SECTION, $this->afterGetSectionData());
    }

    public function testSectionIsUnchangedWithoutQuote(): void
    {
        $this->scopeConfig->method('getValue')->willReturn('profile');
        $this->checkoutSession->method('getQuoteId')->willReturn(null);
        $this->quoteIdMaskResource->expects($this->never())->method('getMaskedQuoteId');

        $this->assertSame(self::SECTION, $this->afterGetSectionData());
    }

    public function testCustomerQuoteIsNotMasked(): void
    {
        $this->scopeConfig->method('getValue')->willReturn('profile');
        $this->setQuote(17);
        $this->quoteIdMaskResource->expects($this->never())->method('getMaskedQuoteId');
        $this->quoteIdMaskFactory->expects($this->never())->method('create');

        $this->assertSame(self::SECTION, $this->afterGetSectionData());
    }

    public function testReplacedQuoteDoesNotExposePreviousId(): void
    {
        $this->scopeConfig->method('getValue')->willReturn('profile');
        $this->setQuote(null, 43);
        $this->quoteIdMaskResource->expects($this->never())->method('getMaskedQuoteId');

        $this->assertSame(self::SECTION, $this->afterGetSectionData());
    }

    public function testExistingMaskedQuoteIdIsAdded(): void
    {
        $this->scopeConfig->method('getValue')
            ->with(CartSectionMaskedQuoteIdPlugin::TRACKING_PROFILE_ID_PATH)
            ->willReturn('profile');
        $this->setQuote(null);
        $this->quoteIdMaskResource->method('getMaskedQuoteId')->with(42)->willReturn('masked-42');
        $this->quoteIdMaskResource->expects($this->never())->method('save');

        $this->assertSame(self::SECTION + ['masked_quote_id' => 'masked-42'], $this->afterGetSectionData());
    }

    public function testMissingMaskedQuoteIdIsCreated(): void
    {
        $this->scopeConfig->method('getValue')->willReturn('profile');
        $this->setQuote(null);
        $this->quoteIdMaskResource->method('getMaskedQuoteId')->willReturn(null);

        $quoteIdMask = $this->getMockBuilder(QuoteIdMask::class)
            ->disableOriginalConstructor()
            ->addMethods(['setQuoteId', 'getMaskedId'])
            ->getMock();
        $quoteIdMask->expects($this->once())->method('setQuoteId')->with(42)->willReturnSelf();
        $quoteIdMask->method('getMaskedId')->willReturn('new-mask');
        $this->quoteIdMaskFactory->method('create')->willReturn($quoteIdMask);
        $this->quoteIdMaskResource->expects($this->once())->method('save')->with($quoteIdMask);

        $this->assertSame(self::SECTION + ['masked_quote_id' => 'new-mask'], $this->afterGetSectionData());
    }

    private function setQuote(?int $customerId, int $quoteId = 42): void
    {
        $quote = $this->getMockBuilder(Quote::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getId'])
            ->getMock();
        $quote->method('getId')->willReturn($quoteId);
        $quote->setData('customer_id', $customerId);
        $this->checkoutSession->method('getQuoteId')->willReturn('42');
        $this->checkoutSession->method('getQuote')->willReturn($quote);
    }

    private function afterGetSectionData(): array
    {
        $plugin = new CartSectionMaskedQuoteIdPlugin(
            $this->checkoutSession,
            $this->scopeConfig,
            $this->quoteIdMaskFactory,
            $this->quoteIdMaskResource
        );

        return $plugin->afterGetSectionData($this->createMock(Cart::class), self::SECTION);
    }
}
