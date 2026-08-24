# DokuWiki Barcode Plugin

This maintained fork updates the Barcode plugin for current DokuWiki releases
and PHP 8.2 or newer.

It generates QR codes and other barcodes through a local command-line encoder
or a remote image service. The default provider is QRServer over HTTPS.

## Syntax

Insert a QR code for the current page:

```text
~~BARCODE~~
```

Encode a specific URL and apply HTML attributes:

```text
~~BARCODE~url=https://example.com~size=L~id=example-code~class=barcode~~
```

The plugin also supports `tel`, `sms`, `contact`, and `text` payloads. Provider-
specific options can be added with the same `key=value` syntax.

## Providers

- `qrserver`: Remote QR generation over HTTPS; enabled by default.
- `qrencode`: Local QR generation with the `qrencode` command.
- `zint`: Local generation of QR codes and other barcode formats with `zint`.
- `google`: Legacy Google Charts provider; retained for compatibility but the
  service is obsolete and should not be used for new installations.
- `kawa` and `inigma`: Legacy remote providers retained for compatibility.

Select the provider in DokuWiki's Configuration Manager.

### Local providers

On Debian or Ubuntu, install both supported command-line encoders with:

```shell
sudo apt install qrencode zint
```

Local generation keeps encoded data on the wiki server. Ensure PHP is allowed
to execute the selected command.

## Installation

Install the release archive using DokuWiki's Extension Manager, or clone the
repository as `lib/plugins/barcode`:

```shell
git clone https://github.com/brozkeff/dokuwiki-plugin-barcode.git \
  lib/plugins/barcode
```

## Compatibility

The maintained fork is tested on PHP 8.2, 8.3, and 8.4. It retains DokuWiki's
legacy plugin class names because current DokuWiki releases provide compatible
aliases for them.

## Development

Run a syntax check over the PHP sources:

```shell
find . -type f \( -name '*.php' -o -name '*.inc' \) -print0 \
  | xargs -0 -n1 php -l
```

With `qrencode`, `zint`, and PHP's DOM extension installed, run:

```shell
php tests/provider_smoke.php
```

## Upstream and credits

This repository is based on the Barcode plugin by eIrOcA and the later work by
Runout. Compatibility fixes should be proposed to the
[GitLab upstream](https://gitlab.com/dokuwiki-plugins/barcode) where practical.

- [DokuWiki plugin page](https://www.dokuwiki.org/plugin:barcode)
- [Original plugin site](http://www.eiroca.net/doku_barcode)

The plugin is licensed under GPL version 3 or later. See `COPYING`.
