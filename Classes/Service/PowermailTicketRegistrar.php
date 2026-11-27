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

use In2code\Powermail\Domain\Model\Mail;
use Psr\Http\Message\ServerRequestInterface;
use Tientryteam\Tientry\Dto\TicketRequestData;
use Tientryteam\Tientry\Dto\TicketResult;
use TYPO3\CMS\Core\Log\LogManager;
use TYPO3\CMS\Core\Service\FlexFormService;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Thin Powermail -> Tientry adapter. The only place that knows how to
 * read name/email/phone from the Powermail Mail object and the event
 * ID, field markers and ticket language from the plugin settings.
 *
 * It is called by the thank-you listener and by the mail listener.
 * Whichever runs first makes the API call; the other one gets the
 * cached result from TientryApiClient (keyed by event ID + email).
 */
final class PowermailTicketRegistrar
{
    /** Ticket languages the Tientry API supports. */
    public const SUPPORTED_LOCALES = ['en', 'bg'];

    private const FALLBACK_LOCALE = 'en';

    /** Markers used when the Tientry tab leaves the fields empty. */
    private const DEFAULT_NAME_MARKERS = 'name';
    private const DEFAULT_EMAIL_MARKER = 'email';
    private const PHONE_MARKER = 'phone';

    /** @var array<string, mixed> Settings read directly from the plugin FlexForm */
    private array $flexSettings = [];

    public function __construct(
        private readonly TientryApiClient $apiClient,
    ) {}

    /**
     * Reads the Tientry settings directly from the FlexForm of
     * the Powermail content element ($contentData is the tt_content row).
     * Powermail does not pass unknown FlexForm keys to the controller
     * settings, so this is the main source of the Tientry settings.
     */
    public function rememberPluginData(?array $contentData): void
    {
        $this->flexSettings = [];
        $xml = $contentData['pi_flexform'] ?? null;

        if (!is_string($xml) || trim($xml) === '') {
            return;
        }

        try {
            $converted = GeneralUtility::makeInstance(FlexFormService::class)
                ->convertFlexFormContentToArray($xml);
        } catch (\Throwable) {
            return;
        }

        $settings = is_array($converted['settings'] ?? null) ? $converted['settings'] : [];

        foreach (['eventId', 'eventIdManual', 'nameMarkers', 'emailMarker', 'locale'] as $key) {
            if (isset($settings[$key]) && $settings[$key] !== '') {
                $this->flexSettings[$key] = $settings[$key];
            }
        }
    }

    /**
     * @return TicketResult|null null if the form is not set up for Tientry
     *                           (no event selected).
     */
    public function resolve(Mail $mail, array $settings): ?TicketResult
    {
        $eventId = (int)$this->setting($settings, 'eventId');

        if ($eventId <= 0) {
            $eventId = (int)$this->setting($settings, 'eventIdManual');
        }

        if ($eventId <= 0) {
            return null;
        }

        $answers = $mail->getAnswersByFieldMarker();

        $nameMarkers = $this->parseMarkers((string)($this->setting($settings, 'nameMarkers') ?? ''));
        if ($nameMarkers === []) {
            $nameMarkers = [self::DEFAULT_NAME_MARKERS];
        }

        $emailMarkers = $this->parseMarkers((string)($this->setting($settings, 'emailMarker') ?? ''));
        $emailMarker = $emailMarkers[0] ?? self::DEFAULT_EMAIL_MARKER;

        // Several name fields (e.g. "firstname, lastname") are joined with a space.
        $nameParts = [];
        foreach ($nameMarkers as $marker) {
            $value = $this->answerValue($answers, $marker);
            if ($value !== '') {
                $nameParts[] = $value;
            }
        }

        $name = implode(' ', $nameParts);
        $email = $this->answerValue($answers, $emailMarker);
        $phone = $this->answerValue($answers, self::PHONE_MARKER);

        if ($name === '' || $email === '') {
            $message = sprintf(
                'Name or email is missing. Name markers: "%s", email marker: "%s". Check the Tientry tab of the Powermail plugin.',
                implode(', ', $nameMarkers),
                $emailMarker
            );
            GeneralUtility::makeInstance(LogManager::class)
                ->getLogger(__CLASS__)
                ->warning($message, [
                    'eventId' => $eventId,
                    'markersInForm' => array_keys($answers),
                ]);

            return TicketResult::failure($message);
        }

        return $this->apiClient->register(new TicketRequestData(
            eventId: $eventId,
            name: $name,
            email: $email,
            phone: $phone !== '' ? $phone : null,
            locale: $this->resolveLocale((string)($this->setting($settings, 'locale') ?? 'auto')),
        ));
    }

    /**
     * "firstname, lastname" or "firstname lastname" -> ['firstname', 'lastname'].
     * Curly braces are removed, so "{firstname}" works as well.
     *
     * @return list<string>
     */
    private function parseMarkers(string $value): array
    {
        $value = str_replace(['{', '}'], '', strtolower($value));
        $parts = preg_split('/[\s,;]+/', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_unique($parts));
    }

    private function answerValue(array $answers, string $marker): string
    {
        $answer = $answers[$marker] ?? null;

        if ($answer === null) {
            return '';
        }

        $value = $answer->getValue();

        if (is_array($value)) {
            $value = implode(' ', array_filter(array_map('strval', $value), static fn(string $v): bool => trim($v) !== ''));
        }

        return trim((string)$value);
    }

    /**
     * Variables for the Fluid views (thank-you page and emails).
     *
     * @return array<string, mixed>
     */
    public function viewVariables(?TicketResult $result): array
    {
        $success = $result !== null && $result->success;

        return [
            'googleWalletLink' => $success ? $result->googleWalletUrl : null,
            'ticketUrl' => $success ? $result->ticketUrl : null,
        ];
    }

    /**
     * "auto" (or an empty value) uses the language of the current site
     * language if Tientry supports it, otherwise English.
     */
    private function resolveLocale(string $configured): string
    {
        if (in_array($configured, self::SUPPORTED_LOCALES, true)) {
            return $configured;
        }

        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;
        $siteLanguage = $request instanceof ServerRequestInterface ? $request->getAttribute('language') : null;

        if ($siteLanguage instanceof SiteLanguage) {
            $languageCode = strtolower($siteLanguage->getLocale()->getLanguageCode());
            if (in_array($languageCode, self::SUPPORTED_LOCALES, true)) {
                return $languageCode;
            }
        }

        return self::FALLBACK_LOCALE;
    }

    /**
     * Value from the controller settings, or from the FlexForm if empty.
     */
    private function setting(array $settings, string $key): mixed
    {
        $value = $settings[$key] ?? null;

        if ($value === null || $value === '' || $value === 0 || $value === '0') {
            return $this->flexSettings[$key] ?? $value;
        }

        return $value;
    }
}
