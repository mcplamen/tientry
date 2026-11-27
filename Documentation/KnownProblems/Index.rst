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
Do not use double opt-in for forms that are linked to a Tientry event.

..  _known-problems-repeated:

Repeated submissions
====================

Every form submission sends a registration to Tientry. Whether a second
registration with the same email address is accepted depends on the event
settings in Tientry.

..  _known-problems-languages:

Ticket languages
================

Tientry creates tickets in English and Bulgarian. Pages in other languages,
for example German, get English tickets. The buttons on the thank-you page
and in the Powermail emails are translated into English, Bulgarian and
German.

..  _known-problems-apple-wallet:

Apple Wallet
============

Version 1.13 shows a Google Wallet button only. On devices without Google
Wallet the visitor can use the PDF ticket.

..  _known-problems-form-framework:

TYPO3 Form Framework
====================

Version 1.13 supports Powermail only. Support for the TYPO3 Form Framework
(EXT:form) is planned for a future version.

..  _known-problems-powermail-upgrade:

Powermail upgrades
==================

The ready-made templates are copies of the Powermail 13 templates. After a
Powermail update, compare them with the originals in
:file:`EXT:powermail/Resources/Private/Templates/`. If Powermail changed a
template, use your own copy with the partial call (see
:ref:`configuration-own-templates`).
