<?php declare(strict_types=1);

namespace LokiCheckout\DotdigitalgroupEmail\Test\Integration;

use Dotdigitalgroup\Email\Helper\Config;
use Dotdigitalgroup\Email\ViewModel\DotdigitalConfigurationView;
use Dotdigitalgroup\Email\ViewModel\DotdigitalEmailCaptureView;
use Dotdigitalgroup\Email\ViewModel\DotdigitalTagView;
use Magento\Framework\View\LayoutFactory;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class LayoutTest extends TestCase
{
    private const TRACKING_CONFIG_PATH = 'connector_configuration/tracking/tracking_profile_id';

    public function testUpstreamEmailCaptureBlockIsAddedToEveryPage(): void
    {
        $blocks = $this->getBlocks('default', 'dotdigital.email.capture');

        $this->assertCount(1, $blocks);
        $this->assertSame(
            'Dotdigitalgroup_Email::tracking/dotdigital_email_capture.phtml',
            (string)$blocks[0]['template']
        );
    }

    public function testEmailCaptureBlockIsAddedToHyvaLokiCheckout(): void
    {
        $blocks = $this->getBlocks('hyva_loki_checkout', 'dotdigital.email.capture');

        $this->assertCount(1, $blocks);
        $this->assertSame(Config::XML_PATH_CONNECTOR_EMAIL_CAPTURE, (string)$blocks[0]['ifconfig']);
        $this->assertSame(
            'Dotdigitalgroup_Email::tracking/dotdigital_email_capture.phtml',
            (string)$blocks[0]['template']
        );

        $viewModel = $blocks[0]->xpath('arguments/argument[@name="view_model"]');
        $this->assertSame(
            DotdigitalEmailCaptureView::class,
            trim((string)$viewModel[0], " \f\n\r\t\v\x00")
        );
    }

    public function testTrackingBlocksAreAddedToHyvaLokiCheckout(): void
    {
        $tagBlocks = $this->getBlocks('hyva_loki_checkout', 'dotdigital.tag');
        $this->assertCount(1, $tagBlocks);
        $this->assertSame('Dotdigitalgroup_Email::tracking/dotdigital_tag.phtml', (string)$tagBlocks[0]['template']);
        $this->assertSame(self::TRACKING_CONFIG_PATH, (string)$tagBlocks[0]['ifconfig']);
        $this->assertViewModel(DotdigitalTagView::class, $tagBlocks[0]);

        $configurationBlocks = $this->getBlocks('hyva_loki_checkout', 'dotdigital.configuration');
        $this->assertCount(1, $configurationBlocks);
        $this->assertSame(
            'LokiCheckout_DotdigitalgroupEmail::tracking/configuration.phtml',
            (string)$configurationBlocks[0]['template']
        );
        $this->assertSame(self::TRACKING_CONFIG_PATH, (string)$configurationBlocks[0]['ifconfig']);
        $this->assertViewModel(DotdigitalConfigurationView::class, $configurationBlocks[0]);
    }

    public function testCartSectionIsLoadedInLumaLokiCheckoutWhenTrackingIsEnabled(): void
    {
        $blocks = $this->getBlocks('loki_checkout', 'loki-checkout.dotdigital.load-cart-section');

        $this->assertCount(1, $blocks);
        $this->assertSame(
            'LokiCheckout_DotdigitalgroupEmail::tracking/load-cart-section.phtml',
            (string)$blocks[0]['template']
        );
        $this->assertSame(self::TRACKING_CONFIG_PATH, (string)$blocks[0]['ifconfig']);

        $removals = $this->getLayoutXml('hyva_loki_checkout')
            ->xpath('//referenceBlock[@name="loki-checkout.dotdigital.load-cart-section"][@remove="true"]');
        $this->assertCount(1, $removals);
    }

    public function testLegacyEmailCaptureBlockIsNotAddedToLokiCheckout(): void
    {
        $this->assertEmpty($this->getBlocks('loki_checkout', 'ddg.email_capture.checkout'));
    }

    private function assertViewModel(string $expectedClass, \SimpleXMLElement $block): void
    {
        $viewModel = $block->xpath('arguments/argument[@name="view_model"]');
        $this->assertSame($expectedClass, trim((string)$viewModel[0], " \f\n\r\t\v\x00"));
    }

    private function getBlocks(string $handle, string $blockName): array
    {
        return $this->getLayoutXml($handle)->xpath('//block[@name="' . $blockName . '"]') ?: [];
    }

    private function getLayoutXml(string $handle): \SimpleXMLElement
    {
        $layout = Bootstrap::getObjectManager()->get(LayoutFactory::class)->create();
        $update = $layout->getUpdate();
        $update->load([$handle]);

        return $update->asSimplexml();
    }
}
