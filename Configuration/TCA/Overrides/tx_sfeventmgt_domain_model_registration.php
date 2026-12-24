<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

// Only if sf_event_mgt is installed. The fields are filled by the
// extension and shown read-only in the registration record.
if (!isset($GLOBALS['TCA']['tx_sfeventmgt_domain_model_registration'])) {
    return;
}

(static function (): void {
    $lll = 'LLL:EXT:tientry/Resources/Private/Language/locallang_be.xlf:';

    ExtensionManagementUtility::addTCAcolumns('tx_sfeventmgt_domain_model_registration', [
        'tx_tientry_status' => [
            'exclude' => true,
            'label' => $lll . 'registration.status',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'readOnly' => true,
                'items' => [
                    ['label' => $lll . 'registration.status.none', 'value' => ''],
                    ['label' => $lll . 'registration.status.active', 'value' => 'active'],
                    ['label' => $lll . 'registration.status.cancelled', 'value' => 'cancelled'],
                    ['label' => $lll . 'registration.status.error', 'value' => 'error'],
                ],
                'default' => '',
            ],
        ],
        'tx_tientry_message' => [
            'exclude' => true,
            'label' => $lll . 'registration.message',
            'config' => [
                'type' => 'text',
                'readOnly' => true,
                'rows' => 2,
            ],
        ],
        'tx_tientry_registration_id' => [
            'exclude' => true,
            'label' => $lll . 'registration.registrationId',
            'config' => [
                'type' => 'number',
                'readOnly' => true,
                'size' => 10,
                'range' => ['lower' => 0],
                'default' => 0,
            ],
        ],
        'tx_tientry_ticket_url' => [
            'exclude' => true,
            'label' => $lll . 'registration.ticketUrl',
            'config' => [
                'type' => 'text',
                'readOnly' => true,
                'rows' => 2,
            ],
        ],
        'tx_tientry_wallet_url' => [
            'exclude' => true,
            'label' => $lll . 'registration.walletUrl',
            'config' => [
                'type' => 'text',
                'readOnly' => true,
                'rows' => 3,
            ],
        ],
    ]);

    ExtensionManagementUtility::addToAllTCAtypes(
        'tx_sfeventmgt_domain_model_registration',
        '--div--;' . $lll . 'sfeventmgt.tab, tx_tientry_status, tx_tientry_message, tx_tientry_registration_id, tx_tientry_ticket_url, tx_tientry_wallet_url'
    );
})();
