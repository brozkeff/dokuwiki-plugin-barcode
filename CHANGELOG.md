# Changelog

All notable changes to the maintained fork are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

## [2026-08-24]

### Changed

- Changed the default provider from obsolete Google Charts to QRServer over
  HTTPS.
- Updated plugin metadata for the maintained GitHub fork.
- Added automated checks for PHP 8.2, 8.3, and 8.4.

### Fixed

- Initialized optional syntax parameters before providers read them.
- Escaped generated image attributes.
- Guarded optional QRServer parameters against missing array keys.
- Safely quoted payloads passed to local barcode commands.
- Repaired Zint parsing, scaling, and default QR symbology handling.
- Removed duplicated QRencode option processing.

[Unreleased]: https://github.com/brozkeff/dokuwiki-plugin-barcode/compare/v2026-08-24...HEAD
[2026-08-24]: https://github.com/brozkeff/dokuwiki-plugin-barcode/releases/tag/v2026-08-24
