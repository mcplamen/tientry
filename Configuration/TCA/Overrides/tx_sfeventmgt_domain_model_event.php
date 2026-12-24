<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

// Only if sf_event_mgt is installed. TYPO3 13 creates the database
// columns from this TCA (Admin Tools > Maintenance > Analyze Database Structure).
if (!isset($GLOBALS['TCA']['tx_sfeventmgt_domain_model_event'])) {
    return;
}

(static function (): void {
    $lll = 'LLL:EXT:tientry/Resources/Private/Language/locallang_be.xlf:';

    ExtensionManagementUtility::addTCAcolumns('tx_sfeventmgt_domain_model_event', [
        'tx_tientry_event_id' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => $lll . 'flexform.eventId',
            'description' => $lll . 'flexform.eventId.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $lll . 'flexform.eventId.none', 'value' => 0],
                ],
                'itemsProcFunc' => \Tientryteam\Tientry\Backend\EventItemsProcFunc::class . '->populate',
                'default' => 0,
            ],
        ],
        'tx_tientry_event_id_manual' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => $lll . 'flexform.eventIdManual',
            'description' => $lll . 'flexform.eventIdManual.description',
            'config' => [
                'type' => 'number',
                'size' => 10,
                'range' => ['lower' => 0],
                'default' => 0,
            ],
        ],
        'tx_tientry_locale' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => $lll . 'flexform.locale',
            'description' => $lll . 'sfeventmgt.locale.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $lll . 'sfeventmgt.locale.auto', 'value' => 'auto'],
                    ['label' => 'English', 'value' => 'en'],
                    ['label' => 'Български (Bulgarian)', 'value' => 'bg'],
                    ['label' => 'Deutsch (German)', 'value' => 'de'],
                    ['label' => 'Español (Spanish)', 'value' => 'es'],
                ],
                'default' => 'auto',
            ],
        ],
    ]);

    ExtensionManagementUtility::addToAllTCAtypes(
        'tx_sfeventmgt_domain_model_event',
        '--div--;' . $lll . 'sfeventmgt.tab, tx_tientry_event_id, tx_tientry_event_id_manual, tx_tientry_locale'
    );
})();
