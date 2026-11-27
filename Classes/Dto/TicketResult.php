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

/**
 * Result of a Tientry API call, independent of the form extension.
 */
final class TicketResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $ticketUrl = null,
        public readonly ?string $googleWalletUrl = null,
        public readonly ?string $errorMessage = null,
    ) {}

    public static function failure(string $errorMessage): self
    {
        return new self(success: false, errorMessage: $errorMessage);
    }

    public static function fromApiResponse(array $data): self
    {
        return new self(
            success: true,
            ticketUrl: $data['ticketUrl'] ?? null,
            googleWalletUrl: $data['googleWalletUrl'] ?? null,
        );
    }
}
