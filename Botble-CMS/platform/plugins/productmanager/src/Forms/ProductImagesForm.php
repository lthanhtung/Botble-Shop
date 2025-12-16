<?php

namespace Botble\ProductManager\Forms;

use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\ProductManager\Http\Requests\ProductImagesRequest;
use Botble\ProductManager\Models\ProductImages;

class ProductImagesForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(ProductImages::class)
            ->setValidatorClass(ProductImagesRequest::class)
            ->add('name', TextField::class, NameFieldOption::make()->required())
            ->add('status', SelectField::class, StatusFieldOption::make())
            ->setBreakFieldPoint('status');
    }
}
