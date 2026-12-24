# Changelog

All notable changes to this extension are documented in this file.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).
Version numbers: the middle number is the TYPO3 major version (13), the
first number counts the releases of the extension.

## [1.13.2] - 2026-11-28

First public release (beta).

### Added

- Powermail 13: registration of form submissions as attendees in Tientry.
  "Tientry" tab in the Powermail plugin with the event (select box loaded
  from the Tientry account, manual event ID as fallback), the field
  markers for the name (one or several fields, joined with a space) and
  the email address, and the ticket language.
- Powermail: Google Wallet and PDF ticket buttons on the thank-you page and
  in the sender and receiver emails (partial `Tientry/TicketLinks` and
  ready-made copies of the Powermail templates), site sets
  `tientryteam/tientry` and `tientryteam/tientry-powermail-templates`, and
  static templates for sites without site sets.
- sf_event_mgt 8: a ticket is created when a registration is confirmed or
  moves up from the waitlist, and cancelled when the visitor cancels. One
  ticket per booking; the number of places is sent as message. "Tientry"
  tab on the event record and read-only ticket status on the registration
  record.
- sf_event_mgt: ViewHelper `tientry:sfEventMgt.ticketLinks` for the
  confirmation page and the emails, ready-made copies of the three
  templates, site set `tientryteam/tientry-sf-event-mgt-templates` and a
  static template.
- Ticket languages English, Bulgarian, German and Spanish; "Automatic"
  follows the language of the page or the registration.
- Powermail and sf_event_mgt are optional: each integration is active only
  if the extension is installed.
- English labels with Bulgarian and German translations.
- Documentation for docs.typo3.org.
