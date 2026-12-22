<?php

use Plandalf\Silverstripe\Markup;
use SilverStripe\View\Parsers\ShortcodeParser;

foreach (['buy', 'checkout', 'timer'] as $kind) {
    ShortcodeParser::get('default')->register(
        'plandalf_' . $kind,
        static fn($args) => Markup::render($kind, (array)$args)
    );
}
