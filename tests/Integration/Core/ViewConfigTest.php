<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

namespace OxidProfessionalServices\Usercentrics\Tests\Integration\Core;

use OxidEsales\Eshop\Core\ViewConfig;
use OxidProfessionalServices\Usercentrics\Service\IntegrationScriptInterface;
use OxidProfessionalServices\Usercentrics\Service\ModuleSettingsInterface;
use OxidProfessionalServices\Usercentrics\Tests\Unit\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Class ViewConfigTest
 */
#[CoversClass(\OxidProfessionalServices\Usercentrics\Core\ViewConfig::class)]
class ViewConfigTest extends UnitTestCase
{
    public function testGetUsercentricsModuleSettings(): void
    {
        $settingsStub = $this->createStub(ModuleSettingsInterface::class);

        $viewConfig = $this->createPartialMock(
            get_class(oxNew(ViewConfig::class)),
            ['getService']
        );
        $viewConfig
            ->expects($this->once())
            ->method('getService')
            ->with(ModuleSettingsInterface::class)
            ->willReturn($settingsStub);

        $this->assertSame($settingsStub, $viewConfig->getUsercentricsModuleSettings());
    }

    public function testGetUsercentricsScript(): void
    {
        $script = $this->createStub(IntegrationScriptInterface::class);
        $script
            ->method('getIntegrationScript')
            ->willReturn('script content');

        $viewConfig = $this->createPartialMock(
            get_class(oxNew(ViewConfig::class)),
            ['getService']
        );
        $viewConfig
            ->expects($this->once())
            ->method('getService')
            ->with(IntegrationScriptInterface::class)
            ->willReturn($script);

        $this->assertEquals('script content', $viewConfig->getUsercentricsScript());
    }
}
