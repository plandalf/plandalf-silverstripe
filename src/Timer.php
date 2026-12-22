<?php
// phpcs:disable PSR1.Files.SideEffects -- Keep the class visible to the manifest when Elemental is optional.

namespace Plandalf\Silverstripe;

use DNADesign\Elemental\Models\BaseElement;

if (!class_exists(BaseElement::class)) {
    return;
}

class Timer extends BaseElement
{
    use Block;

    private static $table_name = 'PlandalfTimer';
    private static $singular_name = 'Deadline timer';
    private static $class_description = 'Show the time left before a deadline.';
    private static $db = [
        'PdTimer' => 'Varchar(255)',
        'PdFrame' => 'Varchar(255)',
    ];
    private static $defaults = [
        'PdFrame' => 'inline',
    ];

    protected const KIND = 'timer';
    protected const OPTIONS = [
        'timer' => ['Timer slug', null],
        'frame' => ['Shows as', Markup::SHOW],
    ];
}
