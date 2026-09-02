# Dokuwiki Plugin: barcode

Renders a 2D barcode in Dokuwiki.

Code based on the barcode plugin from [eIrOcA](http://www.eiroca.net/doku_barcode).

## Fork by Runout

The intention for this fork was to

* be independent from external providers.
* get rid of external traffic.
* not providing payload information to 3rd party.

It includes some enhancements:

* generate QR-codes locally with `qrencode` library
* generate barcodes of various types locally with `zint` library
* render the Code base64-encoded inline
* PHP 8.2 ready

## Description

Dokuwiki plugin to create 2D-Barcodes using different providers.

* **qrencode** (uses locally installed `qrencode` library)
* **zint** (uses locally installed `zint` library).
  See the `zint` manpage for details!
* **Kaywa**
* **QRServer**
* ~~Google Charts~~ (service unavailable. Provider will be removed.)
* ~~I-nigma~~  (service unavailable. Provider will be removed.)

Layout of the barcode can be definited by CSS styles.

## Provider qrencode

Requires the `qrencode` library. Eg for Debian:

```bash
apt install qrencode
```

## Provider zint

Requires the `zint` library. Eg for Debian:

```bash
apt install zint
```

[Zint](https://www.zint.org.uk/) supports a lot of different [barcode types](https://www.zint.org.uk/manual/chapter/6/1). Lookup the [manpage](https://www.zint.org.uk/manual/chapter/4)!


## Links

- https://gitlab.com/dokuwiki-plugins/barcode
- [Doku](https://www.dokuwiki.org/plugin:barcode)
- [Original site](http://www.eiroca.net/doku_barcode)
