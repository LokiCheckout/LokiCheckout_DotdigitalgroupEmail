<?php declare(strict_types=1);

namespace LokiCheckout\DotdigitalgroupEmail\Test\Integration;

use Dotdigitalgroup\Email\Helper\Config;
use Dotdigitalgroup\Email\Model\Connector\Module;
use Dotdigitalgroup\Email\ViewModel\DotdigitalEmailCaptureView;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class UpstreamContractTest extends TestCase
{
    public static function getUpstreamMethods(): array
    {
        return [
            'active modules' => [Module::class, 'fetchActiveModules'],
            'email capture selectors' => [DotdigitalEmailCaptureView::class, 'getLayoutIdentifiers'],
            'email capture postable layouts' => [DotdigitalEmailCaptureView::class, 'getPostableLayouts'],
        ];
    }

    #[DataProvider('getUpstreamMethods')]
    public function testUpstreamMethodIsPublic(string $className, string $methodName): void
    {
        $this->assertTrue(method_exists($className, $methodName), $className . '::' . $methodName . '() is missing');
        $this->assertTrue((new ReflectionMethod($className, $methodName))->isPublic());
    }

    public function testCheckoutIsAPostableLayout(): void
    {
        $viewModel = (new \ReflectionClass(DotdigitalEmailCaptureView::class))->newInstanceWithoutConstructor();

        $this->assertContains('checkout_index_index', $viewModel->getPostableLayouts());
    }

    public function testUpstreamConfigPaths(): void
    {
        $this->assertSame(
            'connector_developer_settings/tracking/email_capture_selectors',
            Config::XML_PATH_CONNECTOR_EMAIL_CAPTURE_SELECTORS
        );
        $this->assertSame('connector_configuration/abandoned_carts/email_capture', Config::XML_PATH_CONNECTOR_EMAIL_CAPTURE);
        $this->assertSame('connector/ajax/emailcapture', Config::EASY_EMAIL_CAPTURE_ROUTE);
    }
}
