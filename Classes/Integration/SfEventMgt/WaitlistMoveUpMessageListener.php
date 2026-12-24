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

use DERHANSEN\SfEventMgt\Event\ModifyUserMessageAttachmentsEvent;
use DERHANSEN\SfEventMgt\Utility\MessageType;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Log\LogManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * When a registration moves up from the waitlist, sf_event_mgt sends the
 * "moved up" email before it dispatches AfterRegistrationMovedFromWaitlist.
 * This listener creates the ticket while that email is prepared, so the
 * email can show the ticket links. WaitlistMovedUpListener is the fallback.
 */
#[AsEventListener(identifier: 'tientry/sf-event-mgt-waitlist-move-up-message')]
final class WaitlistMoveUpMessageListener
{
    public function __construct(
        private readonly SfEventMgtTicketService $ticketService,
    ) {}

    public function __invoke(ModifyUserMessageAttachmentsEvent $event): void
    {
        if ($event->getType() !== MessageType::REGISTRATION_WAITLIST_MOVE_UP) {
            return;
        }

        try {
            $this->ticketService->register($event->getRegistration(), $event->getRequest());
        } catch (\Throwable $e) {
            GeneralUtility::makeInstance(LogManager::class)->getLogger(__CLASS__)
                ->error('Tientry registration for sf_event_mgt failed.', ['exception' => $e->getMessage()]);
        }
    }
}
