..  include:: /Includes.rst.txt

..  _installation:

============
Installation
============

..  _installation-composer:

Composer mode
=============

Run in the root folder of your TYPO3 project:

..  code-block:: bash

    composer require tientryteam/tientry

In Composer mode the extension is active right after installation.

..  _installation-classic:

Classic mode
============

#.  Log in to the TYPO3 backend as an administrator.
#.  Open :guilabel:`Admin Tools > Extensions`.
#.  Select :guilabel:`Get Extensions` in the drop-down at the top, search for
    ``tientry`` and import it.
#.  Activate the extension if it is not active yet.

Install the extension you want to connect as well: Powermail 13 and/or
sf_event_mgt 8. The integrations are switched on automatically for the
installed extensions.

..  _installation-next:

Next steps
==========

#.  Enter the API key: :ref:`configuration-extension`.
#.  Show the ticket buttons on your site: :ref:`configuration-site-set` or
    :ref:`configuration-static-template`.
#.  Connect a form to an event: :ref:`for-editors`.

..  _installation-update:

Updating
========

Update the extension like any other extension, for example with
``composer update tientryteam/tientry``. Then flush the caches in
:guilabel:`Admin Tools > Maintenance > Flush TYPO3 and PHP Cache`.

Read the :ref:`changelog` before you update to a new major version.
