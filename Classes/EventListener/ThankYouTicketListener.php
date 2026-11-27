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

use In2code\Powermail\Events\FormControllerCreateActionBeforeRenderViewEvent;
use Tientryteam\Tientry\Service\PowermailTicketRegistrar;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Log\LogManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

/**
 * Registers the attendee in Tientry when a Powermail form is submitted
 * and passes the ticket links (googleWalletLink, ticketUrl) to the
 * thank-you view. Powermail dispatches this event before it sends the
 * emails, so this listener makes the API call and the mail listener
 * reuses the cached result.
 */
#[AsEventListener(identifier: 'tientry/thank-you-ticket-listener')]
final class ThankYouTicketListener
{
    public function __construct(
        private readonly PowermailTicketRegistrar $registrar,
    ) {}

    public function __invoke(FormControllerCreateActionBeforeRenderViewEvent $event): void
    {
        $mail = $event->getMail();

        if ($mail === null) {
            return;
        }

        try {
            $formController = $event->getFormController();

            $settings = $this->readProtectedProperty($formController, 'settings');
            $settings = is_array($settings) ? $settings : [];

            // The FlexForm of the Powermail content element is the main source of the event ID
            $this->registrar->rememberPluginData($this->findContentData($formController));

            $result = $this->registrar->resolve($mail, $settings);
            $variables = $this->registrar->viewVariables($result);

            $view = method_exists($event, 'getView')
                ? $event->getView()
                : $this->readProtectedProperty($formController, 'view');

            if (is_object($view) && method_exists($view, 'assignMultiple')) {
                $view->assignMultiple($variables);
            }
        } catch (\Throwable $e) {
            GeneralUtility::makeInstance(LogManager::class)
                ->getLogger(__CLASS__)
                ->error('ThankYouTicketListener failed.', ['exception' => $e->getMessage()]);
        }
    }

    /**
     * The tt_content row of the Powermail plugin: first from the Extbase
     * request (attribute currentContentObject), then from the controller
     * property contentObject.
     */
    private function findContentData(object $formController): ?array
    {
        try {
            $request = $this->readProtectedProperty($formController, 'request');

            if (is_object($request) && method_exists($request, 'getAttribute')) {
                $contentObject = $request->getAttribute('currentContentObject');

                if ($contentObject instanceof ContentObjectRenderer) {
                    return $contentObject->data;
                }
            }
        } catch (\Throwable) {
            // try the next source
        }

        try {
            $contentObject = $this->readProtectedProperty($formController, 'contentObject');

            if ($contentObject instanceof ContentObjectRenderer) {
                return $contentObject->data;
            }
        } catch (\Throwable) {
            // no more sources
        }

        return null;
    }

    private function readProtectedProperty(object $object, string $name): mixed
    {
        $property = new \ReflectionProperty($object, $name);
        $property->setAccessible(true);

        return $property->getValue($object);
    }
}