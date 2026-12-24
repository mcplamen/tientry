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

namespace Tientryteam\Tientry\Integration\Powermail;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Configuration\Event\AfterFlexFormDataStructureParsedEvent;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Adds a "Tientry" tab (event + ticket language) to the FlexForm of the
 * Powermail plugin without touching Powermail's own settings.
 */
#[AsEventListener(identifier: 'tientry/powermail-flexform-sheet')]
final class PowermailFlexFormListener
{
    public function __invoke(AfterFlexFormDataStructureParsedEvent $event): void
    {
        $identifier = $event->getIdentifier();

        if (($identifier['tableName'] ?? '') !== 'tt_content'
            || ($identifier['fieldName'] ?? '') !== 'pi_flexform'
            || !str_contains((string)($identifier['dataStructureKey'] ?? ''), 'powermail')
        ) {
            return;
        }

        $filePath = GeneralUtility::getFileAbsFileName('EXT:tientry/Configuration/FlexForms/TientryEvent.xml');
        $xml = @file_get_contents($filePath);

        if ($xml === false) {
            return;
        }

        $ourStructure = GeneralUtility::xml2array($xml);

        if (!is_array($ourStructure) || !isset($ourStructure['sheets']) || !is_array($ourStructure['sheets'])) {
            return;
        }

        $dataStructure = $event->getDataStructure();

        foreach ($ourStructure['sheets'] as $sheetKey => $sheet) {
            $dataStructure['sheets'][$sheetKey] = $sheet;
        }

        $event->setDataStructure($dataStructure);
    }
}
