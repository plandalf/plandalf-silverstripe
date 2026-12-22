<?php

use Plandalf\Silverstripe\Markup;

require_once __DIR__ . '/../src/Markup.php';

$check = static function (bool $ok, string $message): void {
    if (!$ok) {
        throw new RuntimeException($message);
    }
};

foreach (['admin.plandalf.dev', 'shop-1.plandalf.dev', 'a.b.plandalf.dev'] as $host) {
    $check(Markup::host($host), $host);
}
foreach (['plandalf.dev', '.plandalf.dev', 'evil.plandalf.dev:80', 'bad.plandalf.dev/path',
    'a.plandalf.dev.evil', '-x.plandalf.dev', 'https://admin.plandalf.dev', 'a".plandalf.dev', null] as $host) {
    $check(!Markup::host($host), (string)$host);
}
$attack = '"><img src=x onerror=alert(1)>';
foreach (['timer', 'checkout', 'buy'] as $kind) {
    $check(Markup::render($kind, ['link' => $attack, 'timer' => $attack], 'live') === '', $kind);
}
$args = ['link' => 'https://shop.plandalf.dev/c/abc-123/?q=1#test', 'class' => $attack, 'label' => $attack];
$html = Markup::render('buy', $args + ['frame' => $attack, 'size' => $attack, 'align' => $attack], 'test');
$check(!str_contains($html, '<img') && substr_count($html, '&lt;img') === 2, 'escape');
foreach (['present="abc-123"', 'frame="modal"', 'size="standard"', 'mode="test"', 'text-align: left'] as $attr) {
    $check(str_contains($html, $attr), $attr);
}
foreach (Markup::OPEN as $frame => $label) {
    $html = Markup::render('buy', ['link' => 'x', 'class' => '', 'frame' => $frame, 'timer' => 'sale'], 'live');
    $check(!str_contains($html, ' class=') && str_contains($html, 'apply-promo="sale"'), 'options');
    $check(str_contains($html, "frame=\"$frame\""), $label);
}
foreach (Markup::SHOW as $frame => $label) {
    $html = Markup::render('timer', ['timer' => 'sale', 'frame' => $frame], 'test');
    $check($html === "<div data-plandalf-promo=\"sale\" data-plandalf-frame=\"$frame\"></div>", $label);
}
$check(
    Markup::render('checkout', ['link' => 'course', 'mode' => 'test'], 'live')
    === '<div style="isolation: isolate; width: 100vw; max-width: 100%" data-plandalf-mount="course"'
    . ' data-plandalf-mode="test"></div>',
    'checkout'
);
echo "Host, option, escaping and rendering checks passed.\n";
