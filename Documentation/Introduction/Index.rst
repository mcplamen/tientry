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

This extension connects Tientry with two TYPO3 extensions:

*   `Powermail <https://extensions.typo3.org/extension/powermail>`__
    (forms), see :ref:`for-editors`,
*   `Event management and registration (sf_event_mgt)
    <https://extensions.typo3.org/extension/sf_event_mgt>`__, see
    :ref:`sf-event-mgt`.

You need only one of them. For example, when a visitor submits a Powermail
form that is linked to a Tientry event:

#.  The extension sends the visitor's name, email address and, if the form
    has one, phone number to Tientry.
#.  Tientry registers the visitor as an attendee and creates the ticket.
#.  The visitor sees an :guilabel:`Add to Google Wallet` button and a
    :guilabel:`Download PDF ticket` button on the thank-you page.
#.  The same buttons appear in the confirmation email to the visitor and in
    the notification email to the site owner.

Tientry also sends its own email with the ticket to the attendee.

The events are managed in Tientry. In TYPO3 you only choose which Tientry
event a form or an sf_event_mgt event belongs to.

..  _requirements:

Requirements
============

*   TYPO3 13.4 LTS
*   PHP 8.2 or later
*   Powermail 13 and/or sf_event_mgt 8.6 or later (8.x)
*   A Tientry account at https://tientry.eu with at least one event
*   An API key from that account. Create it in Tientry under
    :guilabel:`My account > API keys`.

..  _limitations:

Scope of version 1.13
=====================

Version 1.13 is a beta release and supports Powermail and sf_event_mgt.
Support for the TYPO3 Form Framework (EXT:form) is planned for a future
version.

See :ref:`known-problems` for the current limitations.
