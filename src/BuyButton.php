<?php
// phpcs:disable PSR1.Files.SideEffects -- Keep the class visible to the manifest when Elemental is optional.

namespace Plandalf\Silverstripe;

use DNADesign\Elemental\Models\BaseElement;

if (!class_exists(BaseElement::class)) {
    return;
}

class BuyButton extends BaseElement
{
    use Block;

    private static $table_name = 'PlandalfBuyButton';
    private static $singular_name = 'Buy button';
    private static $class_description = 'Open a Plandalf Checkout from a button.';
    private static $db = [
        'PdLink' => 'Varchar(2048)',
        'PdLabel' => 'Varchar(255)',
        'PdFrame' => 'Varchar(255)',
        'PdSize' => 'Varchar(255)',
        'PdAlign' => 'Varchar(255)',
        'PdClass' => 'Varchar(255)',
        'PdTimer' => 'Varchar(255)',
        'PdMode' => 'Varchar(255)',
    ];
    private static $defaults = [
        'PdLabel' => 'Buy now',
        'PdFrame' => 'modal',
        'PdSize' => 'standard',
        'PdAlign' => 'left',
        'PdClass' => 'button',
    ];

    protected const KIND = 'buy';
    protected const OPTIONS = [
        'link' => ['Checkout link', null],
        'label' => ['Button text', null],
        'frame' => ['Opens as', Markup::OPEN],
        'size' => ['Checkout size', Markup::SIZE],
        'align' => ['Alignment', Markup::ALIGN],
        'class' => ['CSS class', null],
        'timer' => ['Timer slug', null],
        'mode' => ['Mode', ['' => 'Site default'] + Markup::MODES],
    ];
}
