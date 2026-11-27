..  include:: /Includes.rst.txt

..  _configuration:

=============
Configuration
=============

You need three things:

#.  The Tientry API key in the extension configuration.
#.  The ticket buttons in the Powermail templates, either with the ready-made
    templates of this extension or in your own templates.
#.  A Powermail form that is linked to a Tientry event (see
    :ref:`for-editors`).

..  _configuration-extension:

Extension configuration
=======================

Open :guilabel:`Admin Tools > Settings > Extension Configuration`, select
``tientry`` and fill in the fields.

..  list-table::
    :header-rows: 1
    :widths: 20 25 55

    *   -   Option
        -   Default
        -   Description
    *   -   ``apiBaseUrl``
        -   ``https://tientry.eu/api``
        -   Address of the Tientry API. Change it only if you run your own
            Tientry server. The address must start with ``https://``; plain
            ``http://`` is allowed for ``localhost`` only.
    *   -   ``apiKey``
        -   *(empty)*
        -   Your Tientry API key. Create it in Tientry under
            :guilabel:`My account > API keys`. The events of the account that
            owns the key appear in the Powermail plugin.

The extension sends the key in the HTTP header ``X-API-Key``. It never writes
the key to the TYPO3 log.

..  important::

    Anyone with the API key can register attendees for the events of your
    Tientry account. Keep it private and do not commit
    :file:`config/system/settings.php` with the key to a public repository.

..  _configuration-templates:

Ticket buttons in the Powermail templates
=========================================

The buttons are rendered by the partial
:file:`EXT:tientry/Resources/Private/Partials/Tientry/TicketLinks.html`.
It must be called in three Powermail templates:

*   :file:`Form/Create.html`: the thank-you page,
*   :file:`Mail/SenderMail.html`: the email to the visitor,
*   :file:`Mail/ReceiverMail.html`: the email to the site owner.

The extension ships copies of these Powermail 13 templates with the call
already added. Choose one of the following ways.

..  _configuration-site-set:

Site sets (recommended)
-----------------------

The extension provides two site sets:

..  list-table::
    :header-rows: 1
    :widths: 35 30 35

    *   -   Site set
        -   Label in the backend
        -   What it does
    *   -   ``tientryteam/tientry-powermail-templates``
        -   Tientry: Powermail templates with ticket buttons
        -   Adds the ready-made templates and the partial. Use this set if
            you do not have your own Powermail templates.
    *   -   ``tientryteam/tientry``
        -   Tientry: ticket links partial
        -   Adds only the partial. Use this set if your site package already
            has its own Powermail templates (see
            :ref:`configuration-own-templates`).

To add a set:

#.  Open :guilabel:`Site Management > Sites` and edit your site.
#.  In the field :guilabel:`Sets for this Site`, add one of the sets.
#.  Save and flush the caches.

You can also add the set to the site configuration file
:file:`config/sites/<your-site>/config.yaml`:

..  code-block:: yaml
    :caption: config/sites/<your-site>/config.yaml (excerpt)

    dependencies:
      - in2code/powermail-main
      - tientryteam/tientry-powermail-templates

If Powermail's own site set ``in2code/powermail-main`` is active, TYPO3 loads
it before the Tientry sets.

..  _configuration-static-template:

Static templates (sites without site sets)
------------------------------------------

If your site still uses TypoScript records (:sql:`sys_template`), include
the static template instead:

#.  Open :guilabel:`Site Management > TypoScript` and select the root page.
#.  Edit the TypoScript record and open the tab :guilabel:`Advanced Options`.
#.  Under :guilabel:`Include TypoScript sets`, add one of these entries
    **after** the Powermail entries:

    *   :guilabel:`Tientry: Powermail templates with ticket buttons (tientry)`
    *   :guilabel:`Tientry: ticket links partial (tientry)`

#.  Save and flush the caches.

The static templates load the same TypoScript files as the site sets.

..  _configuration-own-templates:

Your own Powermail templates
----------------------------

If your site package overrides the Powermail templates, use the site set
``tientryteam/tientry`` (or the static template
:guilabel:`Tientry: ticket links partial`) and add one line to each of your
three templates, at the place where the buttons should appear:

..  code-block:: html
    :caption: Form/Create.html, Mail/SenderMail.html, Mail/ReceiverMail.html

    <f:render partial="Tientry/TicketLinks" arguments="{_all}" />

The ready-made templates in
:file:`EXT:tientry/Resources/Private/Templates/` show where the line goes.

..  _configuration-typoscript:

TypoScript reference
====================

The extension sets only view paths of Powermail:

..  code-block:: typoscript
    :caption: Set "tientryteam/tientry" and static template "ticket links partial"

    plugin.tx_powermail.view.partialRootPaths.50 = EXT:tientry/Resources/Private/Partials/

..  code-block:: typoscript
    :caption: Set "tientryteam/tientry-powermail-templates" and static template "Powermail templates with ticket buttons"

    plugin.tx_powermail.view.templateRootPaths.5 = EXT:tientry/Resources/Private/Templates/

The template path uses index ``5``: above Powermail itself (``0`` and ``1``)
and below the indexes site packages usually use (``10``, ``100``). Your own
templates still win.

If your site package already uses index ``50`` for Powermail partials,
override it in your own TypoScript, for example:

..  code-block:: typoscript

    plugin.tx_powermail.view.partialRootPaths.51 = EXT:tientry/Resources/Private/Partials/

..  _configuration-styling:

Styling the buttons
===================

The buttons use inline styles, because email clients ignore most style
sheets. On the website you can style them with these CSS classes:

*   ``.tientry-ticket-links``: wrapper,
*   ``.tientry-ticket-link``: both buttons,
*   ``.tientry-ticket-link--wallet``: the Google Wallet button,
*   ``.tientry-ticket-link--pdf``: the PDF ticket button.

To change the markup, copy the partial :file:`Tientry/TicketLinks.html` to
your site package and register your partial path with a higher index than
``50``.

..  _configuration-labels:

Labels and translations
=======================

The extension comes with English labels and translations into Bulgarian
and German. The frontend labels are in
:file:`EXT:tientry/Resources/Private/Language/locallang.xlf`, with the keys
``ticket.addToWallet``, ``ticket.walletHint`` and ``ticket.downloadPdf``.

To change a label, override the language file in the :file:`ext_localconf.php`
of your site package:

..  code-block:: php
    :caption: EXT:my_sitepackage/ext_localconf.php

    $GLOBALS['TYPO3_CONF_VARS']['SYS']['locallangXMLOverride']['de']
        ['EXT:tientry/Resources/Private/Language/locallang.xlf'][]
        = 'EXT:my_sitepackage/Resources/Private/Language/Overrides/de.tientry.xlf';

See `Custom translations
<https://docs.typo3.org/m/typo3/reference-coreapi/13.4/en-us/ApiOverview/Localization/ManagingTranslations.html>`__
in TYPO3 Explained.
