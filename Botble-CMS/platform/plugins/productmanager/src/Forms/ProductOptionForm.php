<?php

namespace Botble\ProductManager\Forms;

use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\OnOffFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\Fields\OnOffCheckboxField;
use Botble\Base\Forms\Fields\OnOffField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\ProductManager\Http\Requests\ProductOptionRequest;
use Botble\ProductManager\Models\ProductOption;

class ProductOptionForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(ProductOption::class)
            ->setValidatorClass(ProductOptionRequest::class)
            ->add('name', TextField::class, NameFieldOption::make()->required())

            ->addMetaBoxes([
                'product_value' => [
                    'title' => __('Product value'),
                    //                   'content' => view('plugins/productmanager::product-option.list')
                    'content' => view('plugins/productmanager::product-option.list', [
                        'values' => $this->getModel() ? $this->getModel()->values : collect()
                    ])
                ]
            ])

            ->add('status', SelectField::class, StatusFieldOption::make())
            ->add('option_type', 'customSelect', [
                'label' => __('Type'),
                'required' => true,
                'attr' => ['class' => 'form-control option-select'],
                'choices' => [
                    'N/A' => __('Please select option'),
                    // 'Text'=>[
                    //     'Field'=>'Field',
                    // ],
                    'Select' => [
                        'Dropdown' => 'Dropdown',
                        'Checkbox' => 'Checkbox',
                        'Radio' => 'Radio',
                    ]
                ]
            ])
            ->add('required', OnOffField::class, OnOffFieldOption::make()->label(__('Is required?')))

            ->setBreakFieldPoint('status');
    }
}
