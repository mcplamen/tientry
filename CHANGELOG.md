# Changelog

All notable changes to this extension are documented in this file.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and the version numbers follow [Semantic Versioning](https://semver.org/).

## [1.13.1] - 2026-11-26

First public release (beta).

### Added

- Registration of Powermail 13 form submissions as attendees in Tientry
  through the Tientry API (API key in the extension configuration).
- "Tientry" tab in the Powermail plugin: event select box loaded from the
  Tientry account, manual event ID as fallback, field markers for the name
  (one or several fields, joined with a space) and the email address,
  ticket language.
- Ticket language "Automatic", which follows the language of the page.
- Google Wallet and PDF ticket buttons on the thank-you page and in the
  sender and receiver emails (partial `Tientry/TicketLinks` and ready-made
  copies of the Powermail templates).
- Site sets `tientryteam/tientry` and `tientryteam/tientry-powermail-templates`,
  plus static templates for sites without site sets.
- English labels with Bulgarian and German translations.
- Documentation for docs.typo3.org.
