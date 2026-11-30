<?php declare(strict_types=1);

namespace LokiCheckout\DotdigitalgroupEmail\Test\Integration;

use Dotdigitalgroup\Email\ViewModel\DotdigitalEmailCaptureView;
use Magento\Framework\View\LayoutFactory;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class LayoutTest extends TestCase
{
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

    public function testLegacyEmailCaptureBlockIsNotAddedToLokiCheckout(): void
    {
        $this->assertEmpty($this->getBlocks('loki_checkout', 'ddg.email_capture.checkout'));
    }

    private function getBlocks(string $handle, string $blockName): array
    {
        $layout = Bootstrap::getObjectManager()->get(LayoutFactory::class)->create();
        $update = $layout->getUpdate();
        $update->load([$handle]);

        return $update->asSimplexml()->xpath('//block[@name="' . $blockName . '"]') ?: [];
    }
}
