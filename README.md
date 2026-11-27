# Tientry for TYPO3

[![TYPO3 13](https://img.shields.io/badge/TYPO3-13.4-orange.svg)](https://get.typo3.org/version/13)
[![License: GPL v2+](https://img.shields.io/badge/License-GPL%20v2%2B-blue.svg)](LICENSE)

Register visitors who submit a [Powermail](https://extensions.typo3.org/extension/powermail)
form as attendees of an event in [Tientry](https://tientry.eu), and show their
**Google Wallet pass** and **PDF ticket** right after they submit:

* on the Powermail thank-you page,
* in the confirmation email to the visitor,
* in the notification email to the site owner.

The events are created in Tientry. In TYPO3 you only pick the event for each
Powermail form.

| Package           | Value                  |
|-------------------|------------------------|
| Extension key     | `tientry`              |
| Composer package  | `tientryteam/tientry`  |
| TYPO3             | 13.4 LTS               |
| PHP               | 8.2 - 8.4              |
| State             | beta                   |
| Powermail         | 13.x                   |

## Requirements

* A Tientry account with at least one event and an API key
  (Tientry: *My account > API keys*).
* Powermail 13 with a form that has a name field (or several, such as
  first and last name) and an email field. You set their markers in the
  **Tientry** tab of the Powermail plugin; the defaults are `name` and
  `email`.

## Installation

Composer mode:

```bash
composer require tientryteam/tientry
```

Classic mode: install *Tientry* from the TYPO3 Extension Repository in
*Admin Tools > Extensions*.

## Quick start

1. *Admin Tools > Settings > Extension Configuration > tientry*: enter the
   API key.
2. Add the site set **Tientry: Powermail templates with ticket buttons** to
   your site (*Site Management > Sites*). Sites without site sets include
   the static template with the same name in their TypoScript record.
3. Open the Powermail content element, tab **Tientry**, and select the
   event.
4. Submit the form on the website: the thank-you page shows the ticket
   buttons.

## Documentation

The full manual is on
[docs.typo3.org](https://docs.typo3.org/p/tientryteam/tientry/main/en-us/)
and in the folder [Documentation/](Documentation/Index.rst).

## Roadmap

* Support for the TYPO3 Form Framework (EXT:form).

## License

GPL-2.0-or-later, see [LICENSE](LICENSE).
