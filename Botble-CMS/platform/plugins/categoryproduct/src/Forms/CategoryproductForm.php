<?php

namespace Botble\CategoryProduct\Forms;

use Botble\Base\Forms\FieldOptions\DescriptionFieldOption;
use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\Fields\CkEditorField;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\CategoryProduct\Http\Requests\CategoryproductRequest;
use Botble\CategoryProduct\Models\Categoryproduct;

class CategoryproductForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(Categoryproduct::class)
            ->setValidatorClass(CategoryproductRequest::class)
            ->add('name', TextField::class, NameFieldOption::make()->required()->label('Category Product Name'))
            ->add('description', CkEditorField::class, DescriptionFieldOption::make()->required()->label('Description'))
            ->add('status', SelectField::class, StatusFieldOption::make())
            ->add('image',MediaImageField::class)
            ->add('parent_id',
                SelectField::class,
                [
                 'label' => 'Parent Category Product',
                 'choices' => Categoryproduct::all()->pluck('name', 'id')->toArray(),
                 'attr' => [
                     'class' => 'form-control select-search-full',
                 ],
                 'empty_value' => '-- None --'
                ]
            )
            ->setBreakFieldPoint('status');
    }
}
