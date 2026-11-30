<?php declare(strict_types=1);

namespace LokiCheckout\DotdigitalgroupEmail\Test\Unit\Plugin;

use Dotdigitalgroup\Email\ViewModel\DotdigitalEmailCaptureView;
use LokiCheckout\DotdigitalgroupEmail\Plugin\EmailCaptureSelectorsPlugin;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class EmailCaptureSelectorsPluginTest extends TestCase
{
    private const SELECTOR = EmailCaptureSelectorsPlugin::EMAIL_SELECTOR;

    #[DataProvider('getLayoutIdentifiers')]
    public function testAfterGetLayoutIdentifiers(mixed $input, array $expected): void
    {
        $subject = $this->createMock(DotdigitalEmailCaptureView::class);
        $result = (new EmailCaptureSelectorsPlugin())->afterGetLayoutIdentifiers($subject, $input);

        $this->assertSame($expected, $result);
    }

    public static function getLayoutIdentifiers(): array
    {
        return [
            'adds to existing checkout selectors' => [
                ['default' => ['#newsletter'], 'checkout_index_index' => ['#customer-email', '#login-email']],
                ['default' => ['#newsletter'], 'checkout_index_index' => ['#customer-email', '#login-email', self::SELECTOR]],
            ],
            'creates missing checkout key' => [
                ['default' => ['#newsletter'], 'customer_account_login' => ['#email']],
                ['default' => ['#newsletter'], 'customer_account_login' => ['#email'], 'checkout_index_index' => [self::SELECTOR]],
            ],
            'does not add duplicate' => [
                ['checkout_index_index' => [self::SELECTOR, '#customer-email']],
                ['checkout_index_index' => [self::SELECTOR, '#customer-email']],
            ],
            'empty array' => [
                [],
                ['checkout_index_index' => [self::SELECTOR]],
            ],
            'null from invalid JSON' => [
                null,
                ['checkout_index_index' => [self::SELECTOR]],
            ],
            'string checkout selector' => [
                ['checkout_index_index' => '#customer-email'],
                ['checkout_index_index' => ['#customer-email', self::SELECTOR]],
            ],
            'invalid checkout selectors' => [
                ['checkout_index_index' => 42],
                ['checkout_index_index' => [self::SELECTOR]],
            ],
        ];
    }
}
