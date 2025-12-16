<?php

namespace Botble\ProductManager\Forms;

use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\ProductManager\Http\Requests\ProductSkuRequest;
use Botble\ProductManager\Models\ProductSku;

class ProductSkuForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(ProductSku::class)
            ->setValidatorClass(ProductSkuRequest::class)
//            ->add('name', TextField::class, NameFieldOption::make()->required())
//            ->add('status', SelectField::class, StatusFieldOption::make())
//            ->setBreakFieldPoint('status');
            ->add('value', TextField::class, TextFieldOption::make()
                ->label('Công thức SKU')
                ->defaultValue('MF-2443-[%S]')
                ->placeholder('VD: MF-2443-[%S]')
                ->required()
                ->helperText('You can use %s (1 string character) or %d (1 digit) in the format to generate random string. Ex: SKU-%s%s%s-HN-%d%d%d')
            );
    }
}
