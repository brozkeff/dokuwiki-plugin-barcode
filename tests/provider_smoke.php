<?php

define('DOKU_INC', dirname(__DIR__, 4) . '/');
define('DOKU_PLUGIN_BARCODE', dirname(__DIR__) . '/');

require DOKU_PLUGIN_BARCODE . 'api/barcode.inc';

$defaults = [
    'mode' => 0,
    'size' => 'M',
    'text' => "quote ' and $(printf unsafe)",
    'id' => 'barcode" onerror="alert(1)',
    'class' => 'barcode&test',
    'caption' => '',
];

foreach (['google', 'inigma', 'kawa', 'qrserver'] as $provider) {
    $html = QRProvider::getService($provider)->render($defaults);
    assertImageMarkup($provider, $html);
}

foreach (['qrencode', 'zint'] as $provider) {
    $html = QRProvider::getService($provider)->render($defaults);
    assertImageMarkup($provider, $html);

    if (!preg_match('/base64,([^\"]+)/', $html, $matches)) {
        fail($provider . ' did not return an inline image');
    }

    $png = base64_decode(htmlspecialchars_decode($matches[1]), true);
    if (!is_string($png) || !str_starts_with($png, "\x89PNG\r\n\x1a\n")) {
        fail($provider . ' did not return a valid PNG');
    }
}

function assertImageMarkup(string $provider, string $html): void
{
    $document = new DOMDocument();
    @$document->loadHTML($html);
    $image = $document->getElementsByTagName('img')->item(0);

    if (!$image instanceof DOMElement) {
        fail($provider . ' did not render an image');
    }

    if ($image->hasAttribute('onerror')) {
        fail($provider . ' emitted an unsafe event attribute');
    }

    if ($image->getAttribute('id') !== 'barcode" onerror="alert(1)') {
        fail($provider . ' corrupted the escaped ID');
    }
}

function fail(string $message): never
{
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
}
