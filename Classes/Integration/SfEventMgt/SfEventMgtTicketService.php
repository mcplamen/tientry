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

use DERHANSEN\SfEventMgt\Domain\Model\Registration;
use Psr\Http\Message\ServerRequestInterface;
use Tientryteam\Tientry\Dto\TicketRequestData;
use Tientryteam\Tientry\Service\LocaleResolver;
use Tientryteam\Tientry\Service\RegistrationTicketStore;
use Tientryteam\Tientry\Service\TientryApiClient;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Log\LogManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * sf_event_mgt -> Tientry adapter.
 *
 * One ticket per booking: the main registration gets the ticket, the
 * number of places is sent as message. Depending registrations (the
 * extra places of a multi-place booking) and waitlist registrations get
 * no ticket. The external ID "sf_event_mgt:<uid>" makes repeated calls
 * safe: Tientry returns the existing registration instead of a new one.
 */
final class SfEventMgtTicketService
{
    public const EVENT_TABLE = 'tx_sfeventmgt_domain_model_event';
    public const REGISTRATION_TABLE = 'tx_sfeventmgt_domain_model_registration';
    public const EXTERNAL_ID_PREFIX = 'sf_event_mgt:';

    public function __construct(
        private readonly TientryApiClient $apiClient,
        private readonly RegistrationTicketStore $store,
        private readonly LocaleResolver $localeResolver,
        private readonly ConnectionPool $connectionPool,
    ) {}

    public function register(Registration $registration, ?ServerRequestInterface $request = null): void
    {
        $uid = (int)$registration->getUid();

        if ($uid <= 0 || $registration->getWaitlist() || $registration->getMainRegistration() !== null) {
            return;
        }

        $config = $this->eventConfiguration($registration);
        if ($config === null) {
            return;
        }

        $stored = $this->store->get(self::REGISTRATION_TABLE, $uid);
        if ($stored !== null && $stored['status'] === RegistrationTicketStore::STATUS_ACTIVE && $stored['ticketUrl'] !== '') {
            return;
        }

        $name = trim($registration->getFirstname() . ' ' . $registration->getLastname());
        $email = trim($registration->getEmail());

        if ($name === '' || $email === '') {
            $message = 'Name or email of the registration is empty.';
            $this->store->saveError(self::REGISTRATION_TABLE, $uid, $message);
            $this->logger()->warning($message, ['registration' => $uid, 'eventId' => $config['eventId']]);
            return;
        }

        $places = max(1, $registration->getAmountOfRegistrations());

        $result = $this->apiClient->register(new TicketRequestData(
            eventId: $config['eventId'],
            name: $name,
            email: $email,
            phone: trim($registration->getPhone()) ?: null,
            locale: $this->localeResolver->resolve($config['locale'], $registration->getLanguage(), $request),
            company: trim($registration->getCompany()) ?: null,
            message: $places > 1 ? 'Places: ' . $places : null,
            externalId: self::EXTERNAL_ID_PREFIX . $uid,
        ));

        $this->store->saveResult(self::REGISTRATION_TABLE, $uid, $result);
    }

    public function cancel(Registration $registration): void
    {
        $uid = (int)$registration->getUid();

        if ($uid <= 0 || $registration->getMainRegistration() !== null) {
            return;
        }

        $stored = $this->store->get(self::REGISTRATION_TABLE, $uid);
        if ($stored === null || $stored['status'] !== RegistrationTicketStore::STATUS_ACTIVE) {
            // No ticket was created (waitlist, no Tientry event, error), nothing to cancel
            return;
        }

        $config = $this->eventConfiguration($registration);
        if ($config === null) {
            return;
        }

        // sf_event_mgt sends its own cancellation email, so Tientry does not send one
        $result = $this->apiClient->cancelByExternalId($config['eventId'], self::EXTERNAL_ID_PREFIX . $uid, false);

        if ($result['success'] || $result['notFound']) {
            $this->store->markCancelled(self::REGISTRATION_TABLE, $uid);
            return;
        }

        $this->store->saveError(self::REGISTRATION_TABLE, $uid, 'Cancellation failed: ' . (string)$result['error']);
    }

    /**
     * Tientry settings of the sf_event_mgt event (tab "Tientry").
     *
     * @return array{eventId: int, locale: string}|null null if no Tientry event is set
     */
    private function eventConfiguration(Registration $registration): ?array
    {
        $eventUid = (int)$registration->getEvent()?->getUid();
        if ($eventUid <= 0) {
            return null;
        }

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(self::EVENT_TABLE);
        $queryBuilder->getRestrictions()->removeAll();

        $row = $queryBuilder
            ->select('tx_tientry_event_id', 'tx_tientry_event_id_manual', 'tx_tientry_locale')
            ->from(self::EVENT_TABLE)
            ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($eventUid, Connection::PARAM_INT)))
            ->executeQuery()
            ->fetchAssociative();

        if (!is_array($row)) {
            return null;
        }

        $eventId = (int)$row['tx_tientry_event_id'];
        if ($eventId <= 0) {
            $eventId = (int)$row['tx_tientry_event_id_manual'];
        }

        if ($eventId <= 0) {
            return null;
        }

        return ['eventId' => $eventId, 'locale' => (string)$row['tx_tientry_locale']];
    }

    private function logger(): \Psr\Log\LoggerInterface
    {
        return GeneralUtility::makeInstance(LogManager::class)->getLogger(__CLASS__);
    }
}
