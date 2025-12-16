<?php

namespace Botble\ProductManager\Forms;

use Botble\Base\Forms\FieldOptions\DescriptionFieldOption;
use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\SortOrderFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\ProductManager\Http\Requests\ProductAttributeSetsRequest;
use Botble\ProductManager\Models\ProductAttributes;
use Botble\ProductManager\Models\ProductAttributeSets;
use Botble\Theme\ThemeOption\Fields\NumberField;

class ProductAttributeSetsForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(ProductAttributeSets::class)
            ->setValidatorClass(ProductAttributeSetsRequest::class)
            ->add('name', TextField::class, NameFieldOption::make()->required())
            ->add('description', TextField::class, DescriptionFieldOption::make())
            ->add('attributes', SelectField::class, [
                'label' => 'Thuộc tính',
                'choices' => ProductAttributes::pluck('name', 'id')->toArray(),
                'attr' => [
                    'class' => 'select-full',
                    'multiple' => 'multiple',
                ],
                'selected' => $this->getModel() ? $this->getModel()->attributes()->pluck('id')->all() : [],
            ])
            ->add('status', SelectField::class, StatusFieldOption::make())
            ->add('sort_order',\Botble\Base\Forms\Fields\NumberField::class,
            [
                'label' => 'Thứ tự xuất hiện',
                'attr' => [
                    'readonly' => 'readonly',
                ],
                'default_value' => ProductAttributeSets::max('sort_order') +1,
            ])
            ->add('is_default', SelectField::class,
            [
                'label' => 'Mặt định',
                'choices' => [
                    '1'=> 'Yes',
                    '0'=> 'No',
                ],
            ])

            ->setBreakFieldPoint('status');
    }
}
