# Tientry for TYPO3

[![TYPO3 13](https://img.shields.io/badge/TYPO3-13.4-orange.svg)](https://get.typo3.org/version/13)
[![License: GPL v2+](https://img.shields.io/badge/License-GPL%20v2%2B-blue.svg)](LICENSE)

Wallet-ready tickets for TYPO3 events. Register visitors as attendees of an
event in [Tientry](https://tientry.eu) and show their **Google Wallet pass**
and **PDF ticket** on the website and in the emails. Works with:

* [Powermail](https://extensions.typo3.org/extension/powermail): the ticket
  is created when the form is submitted and shown on the thank-you page and
  in the Powermail emails.
* [sf_event_mgt](https://extensions.typo3.org/extension/sf_event_mgt): the
  ticket is created when a registration is confirmed or moves up from the
  waitlist, and cancelled when the visitor cancels.

The events are created in Tientry. In TYPO3 you only pick the Tientry event
for each Powermail form or sf_event_mgt event.

| Package           | Value                  |
|-------------------|------------------------|
| Extension key     | `tientry`              |
| Composer package  | `tientryteam/tientry`  |
| TYPO3             | 13.4 LTS               |
| PHP               | 8.2 - 8.4              |
| State             | beta                   |
| Powermail         | 13.x (optional)        |
| sf_event_mgt      | 8.6+ (optional)        |

## Requirements

* A Tientry account with at least one event and an API key
  (Tientry: *My account > API keys*).
* Powermail 13 and/or sf_event_mgt 8.
* Powermail: a form with a name field (or several, such as first and last
  name) and an email field. You set their markers in the **Tientry** tab of
  the Powermail plugin; the defaults are `name` and `email`.

## Installation

Composer mode:

```bash
composer require tientryteam/tientry
```

Classic mode: install *Tientry* from the TYPO3 Extension Repository in
*Admin Tools > Extensions*.

## Quick start

*Admin Tools > Settings > Extension Configuration > tientry*: enter the
API key. Then:

### Powermail

1. Add the site set **Tientry: Powermail templates with ticket buttons** to
   your site (*Site Management > Sites*). Sites without site sets include
   the static template with the same name in their TypoScript record.
2. Open the Powermail content element, tab **Tientry**, and select the
   event.
3. Submit the form on the website: the thank-you page shows the ticket
   buttons.

### sf_event_mgt

1. *Admin Tools > Maintenance > Analyze Database Structure*: add the
   `tx_tientry_*` fields.
2. Open the sf_event_mgt event, tab **Tientry**, and select the event.
3. Add the site set **Tientry: sf_event_mgt templates with ticket
   buttons**, or add
   `<tientry:sfEventMgt.ticketLinks registration="{registration}" />` to
   your own confirmation page and email templates (namespace
   `xmlns:tientry="http://typo3.org/ns/Tientryteam/Tientry/ViewHelpers"`).

## Documentation

The full manual is on
[docs.typo3.org](https://docs.typo3.org/p/tientryteam/tientry/main/en-us/)
and in the folder [Documentation/](Documentation/Index.rst).

## Roadmap

* Support for the TYPO3 Form Framework (EXT:form).

## License

GPL-2.0-or-later, see [LICENSE](LICENSE).
