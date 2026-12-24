..  include:: /Includes.rst.txt

..  _for-editors:

===========
For editors
===========

This chapter shows how to connect a Powermail form to an event in Tientry.
Your administrator must have entered the Tientry API key first (see
:ref:`configuration-extension`).

..  _editor-form-fields:

Prepare the form fields
=======================

Tientry needs the name and the email address of the visitor. Every Powermail
field has a **marker** (its variable name). You find it in the field record,
tab :guilabel:`Extended`, section :guilabel:`Variables`, field
:guilabel:`Individual Fieldname to use as Variable`. Powermail creates the
marker from the field title; to set it yourself, enable
:guilabel:`Add my own Variable Name`.

..  figure:: /Images/field.png
    :alt: Powermail field record, tab Extended, section Variables with the
        marker name of the field
    :class: with-shadow
    :zoom: lightbox

    The marker of a Powermail field, here name

In the tab :guilabel:`Tientry` of the Powermail plugin you tell the
extension which markers to use (see :ref:`editor-select-event`):

..  list-table::
    :header-rows: 1
    :widths: 30 20 50

    *   -   Field in the Tientry tab
        -   Empty means
        -   Content
    *   -   :guilabel:`Field markers for the name`
        -   ``name``
        -   One marker, or several markers separated by commas if the name
            is split into several fields, for example
            ``firstname, lastname``. The values are joined with a space in
            this order. Empty fields are skipped.
    *   -   :guilabel:`Field marker for the email address`
        -   ``email``
        -   The marker of the email field. Tientry sends the ticket to this
            address.

If the form has a field with the marker ``phone``, its value is sent to
Tientry as well. The form can have any other fields; they are not sent to
Tientry.

..  tip::

    Make the name and email fields mandatory in Powermail and give the email
    field the validation "Email". Then a visitor cannot submit the form
    without the data Tientry needs.

..  _editor-select-event:

Select the event
================

#.  Open the page with the Powermail content element in
    :guilabel:`Web > Page` and edit the element.

    ..  figure:: /Images/powermail.png
        :alt: Powermail content element in the page module with the edit button
        :class: with-shadow
        :zoom: lightbox

        Edit the Powermail content element

#.  Open the tab :guilabel:`Plugin`, then the tab :guilabel:`Tientry` in the
    plugin options.

    ..  figure:: /Images/powermail1.png
        :alt: Tab Tientry in the Powermail plugin options with the event, the
            manual event ID, the field markers for name and email address and
            the ticket language
        :class: with-shadow
        :zoom: lightbox

        The tab Tientry in the Powermail plugin

#.  In :guilabel:`Tientry event`, select the event. The list shows the
    events of the Tientry account with the event date and ID. Draft events
    are marked with ``[draft]``.
#.  If your fields do not use the markers ``name`` and ``email``, enter
    your markers in :guilabel:`Field markers for the name` and
    :guilabel:`Field marker for the email address` (see
    :ref:`editor-form-fields`).
#.  Select the :guilabel:`Language of the ticket and the Tientry email`
    (see below).
#.  Save.

If the list shows "Could not load events", the API key is missing or wrong,
or Tientry cannot be reached. Enter the event ID in
:guilabel:`Event ID (manual fallback)` instead. You find the ID in the
address of the event in Tientry: ``/events/5/edit`` means ID ``5``. The
manual field is used only if no event is selected in the list.

A Powermail form without a selected event works as before: nothing is sent
to Tientry.

..  _editor-language:

Language of the ticket
======================

Tientry creates tickets and emails in English, Bulgarian, German and
Spanish.

..  list-table::
    :header-rows: 1
    :widths: 30 70

    *   -   Option
        -   Result
    *   -   Automatic (page language)
        -   The language of the page: Bulgarian, German or Spanish on pages in
            these languages, English on all other pages. This is the default.
    *   -   English, Български (Bulgarian), Deutsch (German), Español (Spanish)
        -   Always this language.

..  _editor-test:

Test the form
=============

#.  Open the page on the website and submit the form with your own email
    address.
#.  The thank-you page shows the buttons :guilabel:`Add to Google Wallet`
    and :guilabel:`Download PDF ticket`.
#.  Check your mailbox: the Powermail confirmation email contains the same
    buttons, and Tientry sends its own email with the ticket.
#.  The new attendee appears in the event in Tientry.

If the buttons do not appear, see :ref:`known-problems-no-buttons`.
