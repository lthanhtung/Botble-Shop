<?php

namespace Botble\ProductSpefication\Http\Controllers;

use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\ProductSpefication\Http\Requests\SpecificationGroupsRequest;
use Botble\ProductSpefication\Models\SpecificationGroups;
use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductSpefication\Tables\SpecificationGroupsTable;
use Botble\ProductSpefication\Forms\SpecificationGroupsForm;

class SpecificationGroupsController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans(trans('plugins/productspefication::specification_groups.name')), route('specification_groups.index'));
    }

    public function index(SpecificationGroupsTable $table)
    {
        $this->pageTitle(trans('plugins/productspefication::specification_groups.name'));

        return $table->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/productspefication::specification_groups.create'));

        return SpecificationGroupsForm::create()->renderForm();
    }

    public function store(SpecificationGroupsRequest $request)
    {
        $form = SpecificationGroupsForm::create()->setRequest($request);

        $form->save();

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('specification_groups.index'))
            ->setNextUrl(route('specification_groups.edit', $form->getModel()->getKey()))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit(SpecificationGroups $specificationGroups)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $specificationGroups->name]));

        return SpecificationGroupsForm::createFromModel($specificationGroups)->renderForm();
    }

    public function update(SpecificationGroups $specificationGroups, SpecificationGroupsRequest $request)
    {
        SpecificationGroupsForm::createFromModel($specificationGroups)
            ->setRequest($request)
            ->save();

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('specification_groups.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    public function destroy(SpecificationGroups $specificationGroups)
    {
        return DeleteResourceAction::make($specificationGroups);
    }
}
