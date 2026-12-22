<?php

namespace Plandalf\Silverstripe;

use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\TextField;

trait Block
{
    private static $controller_template = 'PlandalfHolder';
    private static $displays_title_in_template = false;
    private static $inline_editable = false;

    public function getType()
    {
        return static::config()->get('singular_name');
    }

    public function getSummary()
    {
        $text = [$this->getField('PdLabel'), $this->getField('PdLink') ?: $this->getField('PdTimer')];
        return implode(' · ', array_filter($text)) ?: static::config()->get('class_description');
    }

    public function getCMSFields()
    {
        $fields = parent::getCMSFields();
        $fields->removeByName(['Title', 'ExtraClass']);
        foreach (static::OPTIONS as $name => [$label, $choices]) {
            $key = 'Pd' . ucfirst($name);
            $fields->removeByName($key);
            $field = $choices ? DropdownField::create($key, $label, $choices) : TextField::create($key, $label);
            if ($name === 'timer') {
                $field->setDescription(Markup::HELP);
            } elseif ($name === 'link') {
                $field->setDescription('Paste a Checkout link or enter its slug.');
            } elseif ($name === 'mode') {
                $field->setDescription(Markup::TEST);
            }
            $fields->addFieldToTab('Root.Main', $field);
        }
        return $fields;
    }

    public function getPlandalfHTML(): string
    {
        $args = [];
        foreach (static::OPTIONS as $name => $spec) {
            $args[$name] = (string)$this->getField('Pd' . ucfirst($name));
        }
        return Markup::render(static::KIND, $args);
    }
}
