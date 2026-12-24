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
namespace Tientryteam\Tientry\ViewHelpers\SfEventMgt;

use Psr\Http\Message\ServerRequestInterface;
use Tientryteam\Tientry\Service\RegistrationTicketStore;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\View\ViewFactoryData;
use TYPO3\CMS\Core\View\ViewFactoryInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Shows the Google Wallet and PDF ticket buttons of an sf_event_mgt
 * registration. Use it in the confirmation page and in the emails of
 * sf_event_mgt:
 *
 *     <html xmlns:tientry="http://typo3.org/ns/Tientryteam/Tientry/ViewHelpers" data-namespace-typo3-fluid="true">
 *     <tientry:sfEventMgt.ticketLinks registration="{registration}" />
 *
 * With "as", the links are only assigned to a variable for own markup:
 *
 *     <tientry:sfEventMgt.ticketLinks registration="{registration}" as="ticket">
 *         <f:if condition="{ticket.ticketUrl}"><a href="{ticket.ticketUrl}">PDF</a></f:if>
 *     </tientry:sfEventMgt.ticketLinks>
 *
 * Nothing is rendered if the registration has no active Tientry ticket.
 */
final class TicketLinksViewHelper extends AbstractViewHelper
{
    private const TABLE = 'tx_sfeventmgt_domain_model_registration';
    private const PARTIAL = 'EXT:tientry/Resources/Private/Partials/Tientry/TicketLinks.html';

    protected $escapeOutput = false;

    public function __construct(
        private readonly RegistrationTicketStore $store,
        private readonly ViewFactoryInterface $viewFactory,
    ) {}

    public function initializeArguments(): void
    {
        $this->registerArgument('registration', 'mixed', 'sf_event_mgt registration object or its uid', true);
        $this->registerArgument('as', 'string', 'Assign the links to this variable and render the tag content instead of the buttons');
    }

    public function render(): string
    {
        $registration = $this->arguments['registration'];
        $uid = is_object($registration) && method_exists($registration, 'getUid')
            ? (int)$registration->getUid()
            : (int)$registration;

        $stored = $this->store->get(self::TABLE, $uid);
        $active = $stored !== null && $stored['status'] === RegistrationTicketStore::STATUS_ACTIVE;

        $links = [
            'googleWalletLink' => $active && $stored['googleWalletUrl'] !== '' ? $stored['googleWalletUrl'] : null,
            'ticketUrl' => $active && $stored['ticketUrl'] !== '' ? $stored['ticketUrl'] : null,
        ];

        $as = (string)($this->arguments['as'] ?? '');
        if ($as !== '') {
            $variables = $this->renderingContext->getVariableProvider();
            $variables->add($as, $links + ['googleWalletUrl' => $links['googleWalletLink']]);
            $content = (string)$this->renderChildren();
            $variables->remove($as);
            return $content;
        }

        if ($links['googleWalletLink'] === null && $links['ticketUrl'] === null) {
            return '';
        }

        $view = $this->viewFactory->create(new ViewFactoryData(
            templatePathAndFilename: GeneralUtility::getFileAbsFileName(self::PARTIAL),
            request: $this->currentRequest(),
        ));
        $view->assignMultiple($links);

        return (string)$view->render();
    }

    private function currentRequest(): ?ServerRequestInterface
    {
        if (method_exists($this->renderingContext, 'hasAttribute')
            && $this->renderingContext->hasAttribute(ServerRequestInterface::class)
        ) {
            return $this->renderingContext->getAttribute(ServerRequestInterface::class);
        }

        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;
        return $request instanceof ServerRequestInterface ? $request : null;
    }
}
