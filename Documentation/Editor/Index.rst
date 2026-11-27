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

Tientry needs the name and the email address of the visitor. In the
Powermail form record, the fields must have these **markers**. You find the
marker of a field in the tab :guilabel:`Extended`, section
:guilabel:`Variables`. Powermail creates the marker from the field title; to
set it yourself, enable :guilabel:`Enter your own Variable Name`:

..  list-table::
    :header-rows: 1
    :widths: 20 20 60

    *   -   Marker
        -   Required
        -   Content
    *   -   ``name``
        -   yes
        -   Full name of the visitor. Use one field for the whole name.
    *   -   ``email``
        -   yes
        -   Email address of the visitor. Tientry sends the ticket to this
            address.
    *   -   ``phone``
        -   no
        -   Phone number.

The form can have any other fields. They are not sent to Tientry.

..  tip::

    Make the fields ``name`` and ``email`` mandatory in Powermail and give
    ``email`` the validation "Email". Then a visitor cannot submit the form
    without the data Tientry needs.

..  _editor-select-event:

Select the event
================

#.  Open the page with the Powermail content element in
    :guilabel:`Web > Page` and edit the element.
#.  Open the tab :guilabel:`Tientry`.
#.  In :guilabel:`Tientry event`, select the event. The list shows the
    events of the Tientry account with the event date and ID. Draft events
    are marked with ``[draft]``.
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

Tientry creates tickets and emails in English and Bulgarian.

..  list-table::
    :header-rows: 1
    :widths: 30 70

    *   -   Option
        -   Result
    *   -   Automatic (page language)
        -   Bulgarian on Bulgarian pages, English on all other pages. This is
            the default.
    *   -   English
        -   Always English.
    *   -   Български (Bulgarian)
        -   Always Bulgarian.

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
