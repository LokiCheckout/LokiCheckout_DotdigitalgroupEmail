<?php declare(strict_types=1);

namespace LokiCheckout\DotdigitalgroupEmail\Test\Integration;

use Composer\InstalledVersions;
use Dotdigitalgroup\Email\Model\Connector\Module;
use Dotdigitalgroup\Email\ViewModel\DotdigitalEmailCaptureView;
use LokiCheckout\Core\Config\LokiCheckoutModules;
use LokiCheckout\DotdigitalgroupEmail\Plugin\EmailCaptureSelectorsPlugin;
use LokiCheckout\DotdigitalgroupEmail\Plugin\ModulePlugin;
use Magento\Framework\ObjectManager\Config\Reader\Dom as DiConfigReader;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

class DiConfigurationTest extends TestCase
{
    public function testModuleIsAddedToLokiCheckoutModules(): void
    {
        $config = $this->readDiConfig('global');
        $modules = $config[LokiCheckoutModules::class]['arguments']['modules'] ?? [];

        $this->assertArrayHasKey('LokiCheckout_DotdigitalgroupEmail', $modules);
    }

    public function testModulePluginIsRegisteredOnConnectorModule(): void
    {
        $plugins = $this->readDiConfig('global')[Module::class]['plugins'] ?? [];

        $this->assertArrayHasKey('loki_checkout_dotdigitalgroup_email', $plugins);
        $this->assertSame(ModulePlugin::class, $plugins['loki_checkout_dotdigitalgroup_email']['instance']);
    }

    public function testActiveModulesContainLokiModule(): void
    {
        $module = Bootstrap::getObjectManager()->create(Module::class);
        $names = array_column($module->fetchActiveModules(), 'name');

        $this->assertContains(Module::MODULE_DESCRIPTION, $names);
        $this->assertContains(ModulePlugin::MODULE_DESCRIPTION, $names);
    }

    public function testActiveModulesContainInstalledVersionOfLokiModule(): void
    {
        $module = Bootstrap::getObjectManager()->create(Module::class);
        $versions = array_column($module->fetchActiveModules(), 'version', 'name');
        $installedVersion = InstalledVersions::getPrettyVersion(ModulePlugin::PACKAGE_NAME);

        $this->assertNotEmpty($installedVersion);
        $this->assertSame($installedVersion, $versions[ModulePlugin::MODULE_DESCRIPTION] ?? null);
    }

    public function testEmailCapturePluginIsOnlyRegisteredInFrontend(): void
    {
        $pluginName = 'loki_checkout_dotdigitalgroup_email_capture_selectors';

        $frontendPlugins = $this->readDiConfig('frontend')[DotdigitalEmailCaptureView::class]['plugins'] ?? [];
        $this->assertArrayHasKey($pluginName, $frontendPlugins);
        $this->assertSame(EmailCaptureSelectorsPlugin::class, $frontendPlugins[$pluginName]['instance']);

        $globalPlugins = $this->readDiConfig('global')[DotdigitalEmailCaptureView::class]['plugins'] ?? [];
        $this->assertArrayNotHasKey($pluginName, $globalPlugins);
    }

    private function readDiConfig(string $scope): array
    {
        return Bootstrap::getObjectManager()->get(DiConfigReader::class)->read($scope);
    }
}
