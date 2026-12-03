<?php declare(strict_types=1);

namespace LokiCheckout\DotdigitalgroupEmail\Test\Unit\Plugin;

use Composer\InstalledVersions;
use Dotdigitalgroup\Email\Model\Connector\Module;
use LokiCheckout\DotdigitalgroupEmail\Plugin\ModulePlugin;
use PHPUnit\Framework\TestCase;

class ModulePluginTest extends TestCase
{
    public function testAppendsLokiModuleToExistingModules(): void
    {
        $existing = ['name' => 'Other module', 'version' => '1.0.0'];
        $result = (new ModulePlugin())->beforeFetchActiveModules($this->createMock(Module::class), [$existing]);

        $this->assertCount(1, $result);
        $modules = $result[0];
        $this->assertCount(2, $modules);
        $this->assertSame($existing, $modules[0]);
        $this->assertSame(ModulePlugin::MODULE_DESCRIPTION, $modules[1]['name']);
        $this->assertSame(
            (string)InstalledVersions::getPrettyVersion(ModulePlugin::PACKAGE_NAME),
            $modules[1]['version']
        );
    }

    public function testAddsLokiModuleWithoutExistingModules(): void
    {
        $result = (new ModulePlugin())->beforeFetchActiveModules($this->createMock(Module::class));

        $this->assertCount(1, $result[0]);
        $this->assertSame(ModulePlugin::MODULE_DESCRIPTION, $result[0][0]['name']);
    }
}
