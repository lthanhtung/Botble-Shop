<?php

namespace Botble\ProductSpefication\Forms;

use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\Base\Forms\MetaBox;
use Botble\ProductSpefication\Http\Requests\SpecificationAttributesRequest;
use Botble\ProductSpefication\Models\SpecificationAttributes;
use Botble\ProductSpefication\Models\SpecificationGroups;

class SpecificationAttributesForm extends FormAbstract
{
    public function setup(): void
    {
        $groups = SpecificationGroups::query()->pluck('name', 'id')->all();

        // Các type có thể chọn
        $types = [
            'text' => 'Text',
            'select' => 'Select',
        ];

        $this
            ->model(SpecificationAttributes::class)
            ->setValidatorClass(SpecificationAttributesRequest::class)
            ->add('group_id', SelectField::class,SelectFieldOption::make()
                ->required()
                ->label('Associated Group')
                ->choices($groups)
                ->attributes(['class' => 'form-control select-search-full'])
            )
//            ->add('group_id',SelectField::class,SelectFieldOption::make()
//                ->required()
//                ->label('Associated Group')
//                ->choices($groups)
//                ->attributes(['class' => 'form-control select-search-full'])
//            )
            ->add('name', TextField::class, NameFieldOption::make()->required())
            ->add('type', SelectField::class,SelectFieldOption::make()
                ->required()
                ->label('Field Type')
                ->choices($types)
            )
            // MetaBox cho options
            // THAY ĐỔI DUY NHẤT: Bỏ style inline, để JS xử lý
            ->addMetaBox(
                MetaBox::make('specification-attribute-options')
                    ->hasTable()
                    ->attributes(['class' => 'specification-attribute-options']) // ← BỎ style
                    ->title('Options')
                    ->content(view('plugins/productspefication::partials.options', [
                        'options' => old('options', $this->getModel()->options ?? [])
                    ]))
                    ->footerContent(view('plugins/productspefication::partials.options-footer'))
            )
            ->add('status', SelectField::class, StatusFieldOption::make())
            ->setBreakFieldPoint('status');
    }
}
