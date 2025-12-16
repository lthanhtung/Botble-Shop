<?php

namespace Botble\ProductManager\Forms;

use Botble\Base\Facades\Assets;
use Botble\Base\Forms\FieldOptions\AutocompleteFieldOption;
use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\OnOffFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\Fields\AutocompleteField;
use Botble\Base\Forms\Fields\OnOffField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\ProductManager\Http\Requests\ProductAttributesRequest;
use Botble\ProductManager\Models\ProductAttributes;

class ProductAttributesForm extends FormAbstract
{
    public function setup(): void
    {
        Assets::addScripts('jquery-ui')
            ->addScriptsDirectly('js/product-attributes.js');


        $this
            ->model(ProductAttributes::class)
            ->setValidatorClass(ProductAttributesRequest::class)
            ->add('name', TextField::class, NameFieldOption::make()->required());
//            ->add('attribute_type', SelectField::class, [
//                'label' => 'Attribute Type',
//                'choices' => [
//                    'text' => 'Text',
//                    'checkbox' => 'Checkbox',
//                    'radio' => 'Radio',
//                    'select' => 'Select',
//                    'dropdown' => 'Dropdown',
//                ],
//                'required' => true,
//            ]);

        $attributeValues = [];

        if ($this->getModel()) {
            $attributeValues = $this->getModel()->values ?? [];
        }

        $this->addMetaBoxes([
            'attribute_values_list' => [
                'title' => 'Value list',
                'content' => view(
                    'plugins/productmanager::product-attributes.values.list',
                    compact('attributeValues')
                )->render(),
                'header_actions' => view('plugins/productmanager::product-attributes.values.actions')->render(),
                'has_table' => true,
            ],
        ]);


        $this->add('status', SelectField::class, StatusFieldOption::make())
            ->add('is_filterable', OnOffField::class, OnOffFieldOption::make()->defaultValue(true))
            ->setBreakFieldPoint('status');
    }
}
