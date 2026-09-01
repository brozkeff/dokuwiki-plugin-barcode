# Changelog

All notable changes to the maintained fork are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

## [2026-09-01]

### Changed

- Rebuilt the fix history as individual, focused commits (PHP 8 compatibility,
  DokuWiki API, Zint repairs, shell quoting, image-attribute escaping, QRServer
  HTTPS).
- Switched the default provider from the obsolete Google Charts service to
  QRServer over HTTPS (Google's QR code service was shut down in 2024).
- Updated plugin metadata and documentation for the maintained fork.

### Fixed

- PHP 8 undefined-array-key warnings in syntax parsing and provider options.
- Stopped requiring the deprecated `lib/plugins/syntax.php` compatibility stub.
- Repaired the Zint provider (parse error, invalid casts, missing `break`).
- Safely quoted payloads passed to local encoder commands.
- Escaped generated image attributes against injection/XSS.
- QRServer requests now use HTTPS with URL-encoded parameters.

## [2026-08-24]

### Changed

- Changed the default provider from obsolete Google Charts to QRServer over
  HTTPS.
- Updated plugin metadata for the maintained GitHub fork.

### Fixed

- Initialized optional syntax parameters before providers read them.
- Escaped generated image attributes.
- Guarded optional QRServer parameters against missing array keys.
- Safely quoted payloads passed to local barcode commands.
- Repaired Zint parsing, scaling, and default QR symbology handling.

[Unreleased]: https://github.com/brozkeff/dokuwiki-plugin-barcode/compare/v2026-09-01...HEAD
[2026-09-01]: https://github.com/brozkeff/dokuwiki-plugin-barcode/releases/tag/v2026-09-01
[2026-08-24]: https://github.com/brozkeff/dokuwiki-plugin-barcode/releases/tag/v2026-08-24
