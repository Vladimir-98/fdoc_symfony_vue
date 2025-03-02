<?php


namespace App\Mapper;

use App\Model\Form\Choice;
use App\Model\Form\FormField;

class FormMapper
{
    public static function map(array $fields): array
    {

        $items = [];
        foreach ($fields as $field) {
            $formField = new FormField();

            $choices = [];
            if (!empty($field['choices'])) {
                foreach ($field['choices'] as $choice) {
                    $choices[] = new Choice($choice['label'], $choice['value']);
                }
            }

            $items[] = $formField
                ->setType($field['type'])
                ->setRequired($field['required'])
                ->setId($field['id'])
                ->setAttr($field['attr'])
                ->setHelp($field['help'])
                ->setLabel($field['label'])
                ->setName($field['name'])
                ->setValue($field['value'])
                ->setDisabled($field['disabled'])
                ->setChoices(!empty($choices) ? $choices : false);
        }

        return $items;
    }
}