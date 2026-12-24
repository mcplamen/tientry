<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

// Static templates for sites that still use sys_template records
// instead of site sets. They load the same files as the site sets.
ExtensionManagementUtility::addStaticFile(
    'tientry',
    'Configuration/TypoScript/',
    'Tientry: ticket links partial'
);

ExtensionManagementUtility::addStaticFile(
    'tientry',
    'Configuration/TypoScript/PowermailTemplates/',
    'Tientry: Powermail templates with ticket buttons'
);

ExtensionManagementUtility::addStaticFile(
    'tientry',
    'Configuration/TypoScript/SfEventMgtTemplates/',
    'Tientry: sf_event_mgt templates with ticket buttons'
);
