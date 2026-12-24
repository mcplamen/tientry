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
namespace Tientryteam\Tientry\Service;

use Tientryteam\Tientry\Dto\TicketResult;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;

/**
 * Reads and writes the Tientry columns (tx_tientry_*) of a registration
 * record of another extension, for example sf_event_mgt.
 *
 * The columns are added by Configuration/TCA/Overrides; TYPO3 13 creates
 * them in the database from the TCA (Analyze Database Structure).
 * Deleted records are read too, so a cancelled registration that the
 * other extension has already deleted can still be cancelled in Tientry.
 */
final class RegistrationTicketStore
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_ERROR = 'error';

    public function __construct(
        private readonly ConnectionPool $connectionPool,
    ) {}

    /**
     * @return array{registrationId: int, status: string, ticketUrl: string, googleWalletUrl: string, message: string}|null
     */
    public function get(string $table, int $uid): ?array
    {
        if ($uid <= 0) {
            return null;
        }

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable($table);
        $queryBuilder->getRestrictions()->removeAll();

        $row = $queryBuilder
            ->select('tx_tientry_registration_id', 'tx_tientry_status', 'tx_tientry_ticket_url', 'tx_tientry_wallet_url', 'tx_tientry_message')
            ->from($table)
            ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($uid, Connection::PARAM_INT)))
            ->executeQuery()
            ->fetchAssociative();

        if (!is_array($row)) {
            return null;
        }

        return [
            'registrationId' => (int)$row['tx_tientry_registration_id'],
            'status' => (string)$row['tx_tientry_status'],
            'ticketUrl' => (string)$row['tx_tientry_ticket_url'],
            'googleWalletUrl' => (string)$row['tx_tientry_wallet_url'],
            'message' => (string)$row['tx_tientry_message'],
        ];
    }

    public function saveResult(string $table, int $uid, TicketResult $result): void
    {
        if ($result->success) {
            $this->update($table, $uid, [
                'tx_tientry_registration_id' => (int)$result->registrationId,
                'tx_tientry_status' => self::STATUS_ACTIVE,
                'tx_tientry_ticket_url' => (string)$result->ticketUrl,
                'tx_tientry_wallet_url' => (string)$result->googleWalletUrl,
                'tx_tientry_message' => '',
            ]);
            return;
        }

        $this->saveError($table, $uid, (string)$result->errorMessage);
    }

    public function saveError(string $table, int $uid, string $message): void
    {
        $this->update($table, $uid, [
            'tx_tientry_status' => self::STATUS_ERROR,
            'tx_tientry_message' => mb_substr($message, 0, 1000),
        ]);
    }

    public function markCancelled(string $table, int $uid): void
    {
        $this->update($table, $uid, [
            'tx_tientry_status' => self::STATUS_CANCELLED,
            'tx_tientry_message' => '',
        ]);
    }

    private function update(string $table, int $uid, array $values): void
    {
        if ($uid <= 0) {
            return;
        }

        $this->connectionPool->getConnectionForTable($table)->update($table, $values, ['uid' => $uid]);
    }
}
