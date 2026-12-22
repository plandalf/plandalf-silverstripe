<?php

namespace Plandalf\Silverstripe;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;

class Settings extends Extension
{
    private static $db = [
        'PlandalfHost' => 'Varchar(253)',
        'PlandalfMode' => 'Varchar(4)',
        'PlandalfAll' => 'Boolean',
    ];

    private static $defaults = ['PlandalfHost' => 'admin.plandalf.dev', 'PlandalfMode' => 'live'];

    public function onAfterBuild()
    {
        // Existing SiteConfig rows predate the module's object defaults.
        foreach ($this->owner::get() as $config) {
            if ($config->PlandalfHost === null && $config->PlandalfMode === null) {
                $config->PlandalfHost = 'admin.plandalf.dev';
                $config->PlandalfMode = 'live';
                $config->write();
            }
        }
    }

    public function updateCMSFields(FieldList $fields)
    {
        $fields->addFieldsToTab('Root.Plandalf', [
            TextField::create('PlandalfHost', 'Plandalf host')->setDescription(Markup::HELP),
            DropdownField::create('PlandalfMode', 'Default mode', Markup::MODES)->setDescription(Markup::TEST),
            CheckboxField::create('PlandalfAll', 'Load on every page'),
        ]);
    }

    // CMS 5 uses validate, CMS 6 uses updateValidate.
    public function validate($result)
    {
        $this->updateValidate($result);
    }

    public function updateValidate($result)
    {
        if (!Markup::host($this->owner->PlandalfHost)) {
            $result->addFieldError('PlandalfHost', 'Enter a subdomain of plandalf.dev without a protocol or path.');
        }
        if (!isset(Markup::MODES[$this->owner->PlandalfMode])) {
            $result->addFieldError('PlandalfMode', 'Choose Live or Test.');
        }
    }
}
