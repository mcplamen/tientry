..  include:: /Includes.rst.txt

..  _introduction:

============
Introduction
============

..  _what-it-does:

What does it do?
================

`Tientry <https://tientry.eu>`__ is a service for wallet-ready event tickets.
You create an event in Tientry, and every attendee receives a PDF ticket with
a QR code and a pass for Google Wallet.

This extension connects Tientry with the TYPO3 form extension
`Powermail <https://extensions.typo3.org/extension/powermail>`__. When a
visitor submits a Powermail form that is linked to a Tientry event:

#.  The extension sends the visitor's name, email address and, if the form
    has one, phone number to Tientry.
#.  Tientry registers the visitor as an attendee and creates the ticket.
#.  The visitor sees an :guilabel:`Add to Google Wallet` button and a
    :guilabel:`Download PDF ticket` button on the thank-you page.
#.  The same buttons appear in the confirmation email to the visitor and in
    the notification email to the site owner.

Tientry also sends its own email with the ticket to the attendee.

The events are managed in Tientry. In TYPO3 you only choose which event a
form belongs to.

..  _requirements:

Requirements
============

*   TYPO3 13.4 LTS
*   PHP 8.2 or later
*   Powermail 13
*   A Tientry account at https://tientry.eu with at least one event
*   An API key from that account. Create it in Tientry under
    :guilabel:`My account > API keys`.

..  _limitations:

Scope of version 1.13
=====================

Version 1.13 is a beta release and supports Powermail only. Support for the
TYPO3 Form Framework (EXT:form) is planned for a future version.

See :ref:`known-problems` for the current limitations.
