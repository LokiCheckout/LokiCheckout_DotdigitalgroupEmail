<?php declare(strict_types=1);

namespace LokiCheckout\DotdigitalgroupEmail\Plugin;

use Composer\InstalledVersions;
use Dotdigitalgroup\Email\Model\Connector\Module;

class ModulePlugin
{
    public const MODULE_DESCRIPTION = 'Loki Checkout Compatibility module for Dotdigitalgroup_Email';
    public const PACKAGE_NAME = 'loki-checkout/magento2-dotdigitalgroup-email';

    /**
     * Before fetch active module details
     *
     * @param Module $module
     * @param array $modules
     * @return array
     */
    public function beforeFetchActiveModules(Module $module, array $modules = []): array
    {
        $modules[] = [
            'name' => self::MODULE_DESCRIPTION,
            'version' => $this->getVersion(),
        ];

        return [
            $modules
        ];
    }

    /**
     * Get the version of this composer package
     *
     * @return string
     */
    private function getVersion(): string
    {
        if (false === InstalledVersions::isInstalled(self::PACKAGE_NAME)) {
            return '';
        }

        return (string)InstalledVersions::getPrettyVersion(self::PACKAGE_NAME);
    }
}
