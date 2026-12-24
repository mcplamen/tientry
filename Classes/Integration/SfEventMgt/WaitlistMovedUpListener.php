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

use DERHANSEN\SfEventMgt\Event\AfterRegistrationMovedFromWaitlist;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Log\LogManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Creates the ticket for a registration that moved up from the waitlist,
 * if WaitlistMoveUpMessageListener has not done it already (for example
 * because notifications are disabled).
 */
#[AsEventListener(identifier: 'tientry/sf-event-mgt-waitlist-moved-up')]
final class WaitlistMovedUpListener
{
    public function __construct(
        private readonly SfEventMgtTicketService $ticketService,
    ) {}

    public function __invoke(AfterRegistrationMovedFromWaitlist $event): void
    {
        try {
            $this->ticketService->register($event->getRegistration(), $event->getRequest());
        } catch (\Throwable $e) {
            GeneralUtility::makeInstance(LogManager::class)->getLogger(__CLASS__)
                ->error('Tientry registration for sf_event_mgt failed.', ['exception' => $e->getMessage()]);
        }
    }
}
