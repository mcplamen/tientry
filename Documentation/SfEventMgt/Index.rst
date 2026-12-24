..  include:: /Includes.rst.txt

..  _sf-event-mgt:

===================================
Event management (sf_event_mgt)
===================================

With `Event management and registration (sf_event_mgt)
<https://extensions.typo3.org/extension/sf_event_mgt>`__, visitors register
for an event with the registration form of sf_event_mgt. When the
registration is confirmed, this extension registers the visitor in Tientry
and Tientry creates the ticket.

Supported: sf_event_mgt 8.6 or later 8.x versions on TYPO3 13.4.

..  _sf-event-mgt-flow:

What happens when
=================

..  list-table::
    :header-rows: 1
    :widths: 35 65

    *   -   In sf_event_mgt
        -   In Tientry
    *   -   Registration is saved, but not confirmed yet
        -   Nothing.
    *   -   Registration is confirmed (confirmation link or automatic
            confirmation)
        -   The attendee is registered, the ticket is created and Tientry
            sends its email with the ticket. The confirmation page and the
            confirmation email of sf_event_mgt can show the ticket buttons.
    *   -   Registration is on the waitlist
        -   Nothing. A waitlist place has no ticket.
    *   -   Registration moves up from the waitlist
        -   The attendee is registered and gets the ticket. The "moved up"
            email of sf_event_mgt can show the ticket buttons.
    *   -   Registration is cancelled by the visitor
        -   The ticket is cancelled: the QR code, the PDF and the Google
            Wallet pass stop working. Tientry sends no email, because
            sf_event_mgt sends its own cancellation email.

**One ticket per booking.** If a visitor books several places at once,
sf_event_mgt creates one main registration and one depending registration
per extra place. The main registration gets the ticket; the number of
places is sent to Tientry as message, for example "Places: 3".

Payments are not checked: the ticket is created on confirmation, also for
events with payment.

..  _sf-event-mgt-setup:

Set up
======

#.  Install sf_event_mgt and this extension, and enter the Tientry API key
    (see :ref:`configuration-extension`).
#.  Open :guilabel:`Admin Tools > Maintenance > Analyze Database Structure`
    and add the new ``tx_tientry_*`` fields. TYPO3 creates them from the
    extension's TCA. Do this again after updates of this extension.
#.  Open an sf_event_mgt event record, tab :guilabel:`Tientry`:

    *   :guilabel:`Tientry event`: select the event in Tientry. If the list
        cannot be loaded, enter the ID in
        :guilabel:`Event ID (manual fallback)`.
    *   :guilabel:`Language of the ticket and the Tientry email`:
        "Automatic" uses the language of the page on which the visitor
        registered.

    sf_event_mgt events without a Tientry event work as before.

    ..  figure:: /Images/SfEventMgt/EventTientryTab.png
        :alt: Tab Tientry in an sf_event_mgt event record with the selected
            Tientry event, the manual event ID field and the ticket language
        :class: with-shadow
        :zoom: lightbox

        The tab :guilabel:`Tientry` in the event record

#.  Add the ticket buttons: the site set **Tientry: sf_event_mgt templates
    with ticket buttons**, or the ViewHelper in your own templates (see
    :ref:`sf-event-mgt-templates`).

The fields of the registration form map directly: first name and last name
become the name, plus email address, phone and company. No markers are
needed.

..  _sf-event-mgt-templates:

Ticket buttons in the templates
===============================

The ViewHelper ``tientry:sfEventMgt.ticketLinks`` renders the buttons of a
registration. It renders nothing if the registration has no active ticket.
The buttons are needed in three sf_event_mgt templates:

*   :file:`Event/ConfirmRegistration.html`: page after the confirmation
    link,
*   :file:`Notification/User/RegistrationConfirmed.html`: confirmation email
    to the visitor,
*   :file:`Notification/User/RegistrationWaitlistMoveUp.html`: email when
    the visitor moves up from the waitlist.

Choose one of the following ways.

..  _sf-event-mgt-templates-set:

Ready-made templates (no own sf_event_mgt templates)
----------------------------------------------------

The extension ships copies of these three sf_event_mgt templates with the
ViewHelper already added, in
:file:`EXT:tientry/Resources/Private/Extensions/SfEventMgt/Templates/`. All
other templates still come from sf_event_mgt.

*   Site sets: add the set **Tientry: sf_event_mgt templates with ticket
    buttons** (``tientryteam/tientry-sf-event-mgt-templates``) to your site.
*   Sites without site sets: include the static template with the same name
    in the TypoScript record, after the sf_event_mgt entry.

The set adds:

..  code-block:: typoscript

    plugin.tx_sfeventmgt.view.templateRootPaths.5 = EXT:tientry/Resources/Private/Extensions/SfEventMgt/Templates/

..  important::

    Index ``5`` is higher than the path from the sf_event_mgt setting
    ``sf_event_mgt.view.templateRootPath`` (index ``1``). If your site
    package has its own sf_event_mgt templates, do not use this set: the
    three Tientry copies would replace your versions. Use your own
    templates instead (see below).

..  _sf-event-mgt-templates-own:

Your own sf_event_mgt templates
-------------------------------

Add the namespace to each of the three templates, and the ViewHelper where
the buttons should appear:

..  code-block:: html
    :caption: Example: Notification/User/RegistrationConfirmed.html

    <html xmlns:f="http://typo3.org/ns/TYPO3/CMS/Fluid/ViewHelpers"
          xmlns:tientry="http://typo3.org/ns/Tientryteam/Tientry/ViewHelpers"
          data-namespace-typo3-fluid="true">

    <tientry:sfEventMgt.ticketLinks registration="{registration}" />

Without the ``xmlns:tientry`` line the ViewHelper is not recognized and no
buttons appear. The ready-made templates in the extension show where the
line goes.

For your own markup, use the argument ``as``. The links are then available
as variable, and the content of the tag is rendered instead of the buttons:

..  code-block:: html

    <tientry:sfEventMgt.ticketLinks registration="{registration}" as="ticket">
        <f:if condition="{ticket.ticketUrl}">
            <a href="{ticket.ticketUrl}">Your ticket (PDF)</a>
        </f:if>
        <f:if condition="{ticket.googleWalletLink}">
            <a href="{ticket.googleWalletLink}">Add to Google Wallet</a>
        </f:if>
    </tientry:sfEventMgt.ticketLinks>

..  _sf-event-mgt-backend:

Ticket status in the backend
============================

Each registration record has a tab :guilabel:`Tientry` with read-only
fields:

..  figure:: /Images/reg3.png
    :alt: Tab Tientry in an sf_event_mgt registration record with the status
        Active, the Tientry registration ID, the PDF ticket and the Google
        Wallet link
    :class: with-shadow
    :zoom: lightbox

    The tab :guilabel:`Tientry` in a registration with an active ticket

..  list-table::
    :header-rows: 1
    :widths: 30 70

    *   -   Field
        -   Content
    *   -   Tientry ticket
        -   No ticket, Active, Cancelled or Error.
    *   -   Tientry message
        -   The error message, for example "The event is full." or an
            invalid API key.
    *   -   Tientry registration ID, PDF ticket, Google Wallet link
        -   The data Tientry returned.

..  _sf-event-mgt-limitations:

Limitations
===========

*   If an administrator confirms a registration in the backend,
    sf_event_mgt does not dispatch its confirmation event, so no ticket is
    created.
*   Registrations that are deleted in the backend are not cancelled in
    Tientry. Cancel them in Tientry, or let the visitor cancel through the
    cancellation link of sf_event_mgt.
*   The ticket is created during the confirmation request. If Tientry
    cannot be reached, the registration is still confirmed, the tab
    :guilabel:`Tientry` shows the error, and the visitor gets no ticket.
