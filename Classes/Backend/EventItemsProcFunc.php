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

namespace Tientryteam\Tientry\Backend;

use Tientryteam\Tientry\Service\TientryApiClient;
use TYPO3\CMS\Core\Localization\LanguageService;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * itemsProcFunc for the "Tientry event" select box in the FlexForm.
 *
 * Loads the events of the Tientry account the API key belongs to
 * (GET /events/mine) and adds them as options.
 *
 * TYPO3 creates itemsProcFunc classes with makeInstance(), so no
 * constructor injection here. If the API cannot be reached, the select
 * box keeps only the empty option and the manual event ID field still works.
 */
final class EventItemsProcFunc
{
    private const LLL = 'LLL:EXT:tientry/Resources/Private/Language/locallang_be.xlf:';

    public function populate(array &$params): void
    {
        $client = GeneralUtility::makeInstance(TientryApiClient::class);
        $result = $client->listEvents();

        if (!$result['success']) {
            $reason = mb_strimwidth((string)($result['error'] ?? 'unknown error'), 0, 70, '...');
            $this->setPlaceholderLabel($params, sprintf($this->translate('flexform.eventId.loadError', '- Could not load events: %s (use the manual field) -'), $reason));
            return;
        }

        if ($result['events'] === []) {
            $this->setPlaceholderLabel($params, $this->translate('flexform.eventId.noEvents', '- No events in this Tientry account -'));
            return;
        }

        foreach ($result['events'] as $event) {
            $params['items'][] = [
                'label' => $this->buildLabel($event),
                'value' => $event['id'],
            ];
        }
    }

    private function setPlaceholderLabel(array &$params, string $label): void
    {
        if (isset($params['items'][0])) {
            $params['items'][0]['label'] = $label;
        }
    }

    /**
     * @param array{id: int, title: string, date: ?string, isPublished: bool} $event
     */
    private function buildLabel(array $event): string
    {
        $date = '';

        if (!empty($event['date'])) {
            try {
                $date = (new \DateTimeImmutable($event['date']))->format('Y-m-d');
            } catch (\Throwable) {
                $date = '';
            }
        }

        $title = $event['title'] !== '' ? $event['title'] : 'Event';
        $meta = array_filter([$date, 'ID ' . $event['id']]);
        $label = $title . ' (' . implode(', ', $meta) . ')';

        if (!$event['isPublished']) {
            $label .= ' ' . $this->translate('flexform.eventId.draft', '[draft]');
        }

        return $label;
    }

    private function translate(string $key, string $fallback): string
    {
        $languageService = $GLOBALS['LANG'] ?? null;

        if ($languageService instanceof LanguageService) {
            $label = $languageService->sL(self::LLL . $key);
            if ($label !== '') {
                return $label;
            }
        }

        return $fallback;
    }
}
