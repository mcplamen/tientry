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
namespace Tientryteam\Tientry\Dto;
namespace Tientryteam\Tientry\Integration\SfEventMgt;

use DERHANSEN\SfEventMgt\Event\AfterRegistrationCancelledEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Log\LogManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Cancels the Tientry ticket when the visitor cancels the registration in
 * sf_event_mgt. The ticket and the Google Wallet pass stop working.
 */
#[AsEventListener(identifier: 'tientry/sf-event-mgt-registration-cancelled')]
final class RegistrationCancelledListener
{
    public function __construct(
        private readonly SfEventMgtTicketService $ticketService,
    ) {}

    public function __invoke(AfterRegistrationCancelledEvent $event): void
    {
        try {
            $this->ticketService->cancel($event->getRegistration());
        } catch (\Throwable $e) {
            GeneralUtility::makeInstance(LogManager::class)->getLogger(__CLASS__)
                ->error('Tientry cancellation for sf_event_mgt failed.', ['exception' => $e->getMessage()]);
        }
    }
}
