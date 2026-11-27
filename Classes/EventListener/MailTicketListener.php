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

namespace Tientryteam\Tientry\EventListener;

use In2code\Powermail\Events\SendMailServiceCreateEmailBodyEvent;
use Psr\Http\Message\ServerRequestInterface;
use Tientryteam\Tientry\Service\PowermailTicketRegistrar;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Log\LogManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

/**
 * Adds the ticket links (googleWalletLink, ticketUrl) to the Powermail
 * sender and receiver emails.
 */
#[AsEventListener(identifier: 'tientry/mail-ticket-listener')]
final class MailTicketListener
{
    public function __construct(
        private readonly PowermailTicketRegistrar $registrar,
    ) {}

    public function __invoke(SendMailServiceCreateEmailBodyEvent $event): void
    {
        try {
            $standaloneView = $event->getStandaloneView();
            $variableProvider = $standaloneView->getRenderingContext()->getVariableProvider();

            $mail = $variableProvider->get('mail');

            if (!$mail) {
                return;
            }

            // Usually already done by ThankYouTicketListener, which runs first.
            $request = method_exists($event, 'getRequest') ? $event->getRequest() : ($GLOBALS['TYPO3_REQUEST'] ?? null);
            $contentObject = $request instanceof ServerRequestInterface
                ? $request->getAttribute('currentContentObject')
                : null;
            if ($contentObject instanceof ContentObjectRenderer && is_array($contentObject->data)) {
                $this->registrar->rememberPluginData($contentObject->data);
            }

            $settings = $variableProvider->get('settings');
            $settings = is_array($settings) ? $settings : [];

            $result = $this->registrar->resolve($mail, $settings);

            $standaloneView->assignMultiple($this->registrar->viewVariables($result));
        } catch (\Throwable $e) {
            GeneralUtility::makeInstance(LogManager::class)
                ->getLogger(__CLASS__)
                ->error('MailTicketListener failed.', ['exception' => $e->getMessage()]);
        }
    }
}
