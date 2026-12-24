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
namespace Tientryteam\Tientry\Service;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;

/**
 * Decides the language of the Tientry ticket and email.
 */
final class LocaleResolver
{
    /** Ticket languages the Tientry API supports. */
    public const SUPPORTED = ['en', 'bg', 'de', 'es'];

    public const FALLBACK = 'en';

    /**
     * @param string $configured "auto", "" or one of SUPPORTED
     * @param string|null $preferredLanguageCode e.g. the language stored with a registration
     */
    public function resolve(string $configured, ?string $preferredLanguageCode = null, ?ServerRequestInterface $request = null): string
    {
        $configured = strtolower(trim($configured));
        if (in_array($configured, self::SUPPORTED, true)) {
            return $configured;
        }

        $preferred = strtolower(trim((string)$preferredLanguageCode));
        if (in_array($preferred, self::SUPPORTED, true)) {
            return $preferred;
        }

        $request ??= $GLOBALS['TYPO3_REQUEST'] ?? null;
        $siteLanguage = $request instanceof ServerRequestInterface ? $request->getAttribute('language') : null;

        if ($siteLanguage instanceof SiteLanguage) {
            $languageCode = strtolower($siteLanguage->getLocale()->getLanguageCode());
            if (in_array($languageCode, self::SUPPORTED, true)) {
                return $languageCode;
            }
        }

        return self::FALLBACK;
    }
}
