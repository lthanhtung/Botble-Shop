<?php

namespace Botble\ProductManager\Forms;

use Botble\Base\Forms\FieldOptions\DescriptionFieldOption;
use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\Fields\EditorField;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\ProductManager\Http\Requests\BrandsRequest;
use Botble\ProductManager\Models\Brands;

class BrandsForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(Brands::class)
            ->setValidatorClass(BrandsRequest::class)
            ->add('name', TextField::class, NameFieldOption::make()->required())
            ->add('description', EditorField::class, DescriptionFieldOption::make()->required())
            ->add('status', SelectField::class, StatusFieldOption::make())
            ->add('logo',MediaImageField::class,[
                'label'=>'Logo Brand',
            ])

            ->setBreakFieldPoint('status');
    }
}
