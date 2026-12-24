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

use DERHANSEN\SfEventMgt\Event\AfterRegistrationConfirmedEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Log\LogManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Creates the ticket when a registration is confirmed (confirmation link
 * or automatic confirmation). sf_event_mgt sends its confirmation email
 * after this event, so the email can already show the ticket links.
 */
#[AsEventListener(identifier: 'tientry/sf-event-mgt-registration-confirmed')]
final class RegistrationConfirmedListener
{
    public function __construct(
        private readonly SfEventMgtTicketService $ticketService,
    ) {}

    public function __invoke(AfterRegistrationConfirmedEvent $event): void
    {
        try {
            $this->ticketService->register($event->getRegistration(), $event->getRequest());
        } catch (\Throwable $e) {
            GeneralUtility::makeInstance(LogManager::class)->getLogger(__CLASS__)
                ->error('Tientry registration for sf_event_mgt failed.', ['exception' => $e->getMessage()]);
        }
    }
}
