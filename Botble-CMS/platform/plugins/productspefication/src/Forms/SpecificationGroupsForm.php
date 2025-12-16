<?php

namespace Botble\ProductSpefication\Forms;

use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\ProductSpefication\Http\Requests\SpecificationGroupsRequest;
use Botble\ProductSpefication\Models\SpecificationGroups;

class SpecificationGroupsForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(SpecificationGroups::class)
            ->setValidatorClass(SpecificationGroupsRequest::class)
            ->add('name', TextField::class, NameFieldOption::make()->required())
            ->add('status', SelectField::class, StatusFieldOption::make())
            ->setBreakFieldPoint('status');
    }
}
