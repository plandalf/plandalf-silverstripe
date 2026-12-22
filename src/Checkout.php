<?php
// phpcs:disable PSR1.Files.SideEffects -- Keep the class visible to the manifest when Elemental is optional.

namespace Plandalf\Silverstripe;

use DNADesign\Elemental\Models\BaseElement;

if (!class_exists(BaseElement::class)) {
    return;
}

class Checkout extends BaseElement
{
    use Block;

    private static $table_name = 'PlandalfCheckout';
    private static $singular_name = 'Checkout on the page';
    private static $class_description = 'Show a Plandalf Checkout in the page.';
    private static $db = [
        'PdLink' => 'Varchar(2048)',
        'PdMode' => 'Varchar(255)',
    ];

    protected const KIND = 'checkout';
    protected const OPTIONS = [
        'link' => ['Checkout link', null],
        'mode' => ['Mode', ['' => 'Site default'] + Markup::MODES],
    ];
}
