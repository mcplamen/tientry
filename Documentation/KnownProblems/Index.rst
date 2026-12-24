..  include:: /Includes.rst.txt

..  _known-problems:

==============
Known problems
==============

..  _known-problems-no-buttons:

The ticket buttons do not appear
================================

Check in this order:

#.  The Powermail content element has an event in the tab
    :guilabel:`Tientry`.
#.  The markers in the tab :guilabel:`Tientry` match the markers of the
    form fields (see :ref:`editor-form-fields`). The log entry for a
    missing name or email lists the markers the form really has
    (``markersInForm``).
#.  The API key is set and belongs to the Tientry account that owns the
    event (see :ref:`configuration-extension`).
#.  A site set or static template of this extension is active, or your own
    templates call the partial (see :ref:`configuration-templates`).
#.  The caches are flushed.
#.  :file:`var/log/typo3_*.log` contains a warning or error from
    ``Tientryteam\Tientry``. The message usually names the cause, for
    example an invalid API key.

..  _known-problems-double-optin:

Double opt-in
=============

With Powermail's double opt-in, the attendee is registered in Tientry right
after the form is submitted, not after the confirmation link is clicked.
Do not use double opt-in for forms that are linked to a Tientry event. If
you need a confirmation step, use sf_event_mgt: there the ticket is created
only after the registration is confirmed (see :ref:`sf-event-mgt`).

..  _known-problems-repeated:

Repeated submissions
====================

Every Powermail form submission sends a registration to Tientry. Tientry
does not accept a second registration with the same email address for the
same event, so a second submission shows no ticket buttons; the log
contains the message from Tientry.

With sf_event_mgt, repeated calls for the same registration are safe: the
extension sends the ID of the registration, and Tientry returns the existing
ticket instead of creating a new one.

If an event in Tientry is full, Tientry refuses the registration. The
log, and for sf_event_mgt the registration record, contains "The event is
full.".

..  _known-problems-languages:

Ticket languages
================

Tientry creates tickets in English, Bulgarian, German and Spanish. Pages in
other languages, for example French, get English tickets. The buttons on the
website and in the emails are translated into English, Bulgarian and German;
other languages show the English labels.

..  _known-problems-apple-wallet:

Apple Wallet
============

Version 1.13 shows a Google Wallet button only. On devices without Google
Wallet the visitor can use the PDF ticket.

..  _known-problems-form-framework:

TYPO3 Form Framework
====================

Version 1.13 supports Powermail and sf_event_mgt. Support for the TYPO3 Form
Framework (EXT:form) is planned for a future version.

..  _known-problems-powermail-upgrade:

Powermail and sf_event_mgt upgrades
===================================

The ready-made templates are copies of the Powermail 13 and sf_event_mgt 8.6
templates. After an update of Powermail or sf_event_mgt, compare them with
the originals in :file:`EXT:powermail/Resources/Private/Templates/` and
:file:`EXT:sf_event_mgt/Resources/Private/Templates/`. If a template
changed, use your own copy with the partial call or the ViewHelper (see
:ref:`configuration-own-templates` and :ref:`sf-event-mgt-templates-own`).
