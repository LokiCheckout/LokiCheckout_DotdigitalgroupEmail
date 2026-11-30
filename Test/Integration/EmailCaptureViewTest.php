<?php declare(strict_types=1);

namespace LokiCheckout\DotdigitalgroupEmail\Test\Integration;

use Dotdigitalgroup\Email\Helper\Config;
use Dotdigitalgroup\Email\ViewModel\DotdigitalEmailCaptureView;
use LokiCheckout\DotdigitalgroupEmail\Plugin\EmailCaptureSelectorsPlugin;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class EmailCaptureViewTest extends TestCase
{
    public function testDefaultSelectorsContainLokiEmailField(): void
    {
        $identifiers = $this->getViewModel()->getLayoutIdentifiers();

        $this->assertContains('#customer-email', $identifiers['checkout_index_index']);
        $this->assertContains(EmailCaptureSelectorsPlugin::EMAIL_SELECTOR, $identifiers['checkout_index_index']);
        $this->assertSame(['#newsletter'], $identifiers['default']);
    }

    #[ConfigFixture(
        Config::XML_PATH_CONNECTOR_EMAIL_CAPTURE_SELECTORS,
        '{"default":["#custom-newsletter"]}',
        'website',
        'base'
    )]
    public function testCustomSelectorsAreKeptAndExtended(): void
    {
        $identifiers = $this->getViewModel()->getLayoutIdentifiers();

        $this->assertSame(['#custom-newsletter'], $identifiers['default']);
        $this->assertSame([EmailCaptureSelectorsPlugin::EMAIL_SELECTOR], $identifiers['checkout_index_index']);
    }

    public function testRenderedConfigContainsLokiEmailField(): void
    {
        $html = $this->getViewModel()->renderConfig();

        $this->assertStringContainsString('id="dotdigital-email-capture-config"', $html);
        $this->assertStringContainsString(
            json_encode(EmailCaptureSelectorsPlugin::EMAIL_SELECTOR),
            $html
        );
    }

    private function getViewModel(): DotdigitalEmailCaptureView
    {
        return Bootstrap::getObjectManager()->create(DotdigitalEmailCaptureView::class);
    }
}
