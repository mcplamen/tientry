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
 * Neutral registration data. It knows nothing about Powermail or any
 * other form extension: every adapter translates its own data into
 * this object before calling TientryApiClient.
 */
final class TicketRequestData
{
    public function __construct(
        public readonly int $eventId,
        public readonly string $name,
        public readonly string $email,
        public readonly ?string $phone = null,
        public readonly string $locale = 'en',
    ) {}
}
