<?php

declare(strict_types=1);

/*
 * This file is part of the TYPO3 CMS extension "tientry".
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

/*
 * The integrations are optional: each one is registered only if the
 * extension it connects to is installed and active. class_exists() works
 * in Composer and classic mode, because only active extensions are
 * autoloaded in classic mode.
 */
return static function (ContainerConfigurator $container, ContainerBuilder $containerBuilder): void {
    $services = $container->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->private();

    if (class_exists(\In2code\Powermail\Events\FormControllerCreateActionBeforeRenderViewEvent::class)) {
        $services->load('Tientryteam\\Tientry\\Integration\\Powermail\\', '../Classes/Integration/Powermail/*');
    }

    if (class_exists(\DERHANSEN\SfEventMgt\Event\AfterRegistrationConfirmedEvent::class)) {
        $services->load('Tientryteam\\Tientry\\Integration\\SfEventMgt\\', '../Classes/Integration/SfEventMgt/*');
    }
};
