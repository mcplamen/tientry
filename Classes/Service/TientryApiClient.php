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

use Psr\Log\LoggerInterface;
use Tientryteam\Tientry\Dto\TicketRequestData;
use Tientryteam\Tientry\Dto\TicketResult;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Http\RequestFactory;
use TYPO3\CMS\Core\Log\LogManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * The only connection to the Tientry API. It knows nothing about Powermail.
 *
 * Authentication uses an API key (header X-API-Key) created in Tientry
 * under My account > API keys. The key is never written to the log.
 *
 * register() caches the result for the current request by event ID and
 * email, so the thank-you page and the emails never create more than
 * one registration per form submission.
 */
final class TientryApiClient
{
    private const DEFAULT_BASE_URL = 'https://tientry.eu/api';

    /** @var array<string, TicketResult> */
    private array $cache = [];

    public function __construct(
        private readonly RequestFactory $requestFactory,
        private readonly ExtensionConfiguration $extensionConfiguration,
    ) {}

    public function register(TicketRequestData $data): TicketResult
    {
        $cacheKey = $data->eventId . ':' . strtolower($data->email);

        if (isset($this->cache[$cacheKey])) {
            return $this->cache[$cacheKey];
        }

        $logger = $this->logger();

        try {
            [$baseUrl, $apiKey] = $this->loadConnection();

            $response = $this->requestFactory->request(
                $baseUrl . '/events/' . $data->eventId . '/register',
                'POST',
                [
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                        'X-API-Key' => $apiKey,
                    ],
                    'json' => [
                        'name' => $data->name,
                        'email' => $data->email,
                        'phone' => $data->phone,
                        'locale' => $data->locale,
                    ],
                    'timeout' => 15,
                    // Guzzle throws on 4xx/5xx by default; we want to read
                    // the error message from the response body instead.
                    'http_errors' => false,
                ]
            );

            $statusCode = $response->getStatusCode();
            $json = json_decode($response->getBody()->getContents(), true) ?? [];

            if ($statusCode >= 200 && $statusCode < 300) {
                $result = TicketResult::fromApiResponse($json);
                $logger->info('Tientry ticket created', [
                    'eventId' => $data->eventId,
                    'email' => $data->email,
                ]);
            } else {
                $errorMessage = (string)($json['message'] ?? ('HTTP ' . $statusCode));
                $result = TicketResult::failure($errorMessage);
                $logger->warning('Tientry API returned an error', [
                    'statusCode' => $statusCode,
                    'message' => $errorMessage,
                ]);
            }
        } catch (\Throwable $e) {
            $result = TicketResult::failure($e->getMessage());
            $logger->error('Tientry API call failed', ['exception' => $e->getMessage()]);
        }

        $this->cache[$cacheKey] = $result;
        return $result;
    }

    /**
     * Events of the account the API key belongs to
     * (for the select box in the backend).
     *
     * @return array{success: bool, events: array<int, array{id: int, title: string, date: ?string, isPublished: bool}>, error: ?string}
     */
    public function listEvents(): array
    {
        $logger = $this->logger();

        try {
            [$baseUrl, $apiKey] = $this->loadConnection();

            $response = $this->requestFactory->request(
                $baseUrl . '/events/mine',
                'GET',
                [
                    'headers' => [
                        'Accept' => 'application/json',
                        'X-API-Key' => $apiKey,
                    ],
                    // Called while the backend form loads, so keep the timeout short
                    'timeout' => 5,
                    'http_errors' => false,
                ]
            );

            $statusCode = $response->getStatusCode();
            $json = json_decode($response->getBody()->getContents(), true);

            if ($statusCode !== 200 || !is_array($json)) {
                $error = is_array($json) ? (string)($json['message'] ?? ('HTTP ' . $statusCode)) : ('HTTP ' . $statusCode);
                $logger->warning('Tientry event list failed', ['statusCode' => $statusCode, 'message' => $error]);
                return ['success' => false, 'events' => [], 'error' => $error];
            }

            $events = [];
            foreach ($json as $row) {
                if (!is_array($row) || !isset($row['id'])) {
                    continue;
                }
                $events[] = [
                    'id' => (int)$row['id'],
                    'title' => (string)($row['title'] ?? ''),
                    'date' => isset($row['date']) ? (string)$row['date'] : null,
                    'isPublished' => (bool)($row['isPublished'] ?? true),
                ];
            }

            return ['success' => true, 'events' => $events, 'error' => null];
        } catch (\Throwable $e) {
            $logger->error('Tientry event list failed', ['exception' => $e->getMessage()]);
            return ['success' => false, 'events' => [], 'error' => $e->getMessage()];
        }
    }

    /**
     * @return array{0: string, 1: string} [baseUrl, apiKey]
     * @throws \RuntimeException if the configuration is missing or unsafe
     */
    private function loadConnection(): array
    {
        try {
            $config = $this->extensionConfiguration->get('tientry');
        } catch (\Throwable) {
            $config = [];
        }

        $baseUrl = rtrim((string)($config['apiBaseUrl'] ?? '') ?: self::DEFAULT_BASE_URL, '/');
        $apiKey = trim((string)($config['apiKey'] ?? ''));

        if ($apiKey === '') {
            throw new \RuntimeException('Tientry API key is not configured (Admin Tools > Settings > Extension Configuration > tientry).');
        }

        // The key is sent in a header, so never send it over plain http
        $host = (string)parse_url($baseUrl, PHP_URL_HOST);
        $isHttps = str_starts_with($baseUrl, 'https://');
        $isLocal = in_array($host, ['localhost', '127.0.0.1'], true);

        if (!$isHttps && !$isLocal) {
            throw new \RuntimeException('Tientry API base URL must use https.');
        }

        return [$baseUrl, $apiKey];
    }

    private function logger(): LoggerInterface
    {
        return GeneralUtility::makeInstance(LogManager::class)->getLogger(__CLASS__);
    }
}