<?php

namespace Botble\ProductSpefication\Http\Controllers;

use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\ProductSpefication\Http\Requests\SpecificationAttributesRequest;
use Botble\ProductSpefication\Models\SpecificationAttributes;
use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductSpefication\Tables\SpecificationAttributesTable;
use Botble\ProductSpefication\Forms\SpecificationAttributesForm;

class SpecificationAttributesController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans(trans('plugins/productspefication::specification_attributes.name')), route('specification_attributes.index'));
    }

    public function index(SpecificationAttributesTable $table)
    {
        $this->pageTitle(trans('plugins/productspefication::specification_attributes.name'));

        return $table->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/productspefication::specification_attributes.create'));

        return SpecificationAttributesForm::create()->renderForm();
    }

    public function store(SpecificationAttributesRequest $request)
    {
        $form = SpecificationAttributesForm::create()->setRequest($request);

        // Xử lý options trước khi lưu
        $data = $request->all();
        if ($request->has('options') && is_array($request->input('options'))) {
            $data['options'] = json_encode(array_filter($request->input('options')));
        }
        $form->save($data);


        return $this
            ->httpResponse()
            ->setPreviousUrl(route('specification_attributes.index'))
            ->setNextUrl(route('specification_attributes.edit', $form->getModel()->getKey()))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit(SpecificationAttributes $specificationAttributes)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $specificationAttributes->name]));

        return SpecificationAttributesForm::createFromModel($specificationAttributes)->renderForm();
    }

    public function update(SpecificationAttributes $specificationAttributes, SpecificationAttributesRequest $request)
    {
        $form = SpecificationAttributesForm::createFromModel($specificationAttributes)->setRequest($request);

        // Xử lý options trước khi cập nhật
        $data = $request->all();
        if ($request->has('options') && is_array($request->input('options'))) {
            $data['options'] = json_encode(array_filter($request->input('options')));
        } elseif (!$request->has('options')) {
            $data['options'] = null; // Xóa options nếu không có
        }

        $form->save($data);

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('specification_attributes.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    public function destroy(SpecificationAttributes $specificationAttributes)
    {
        return DeleteResourceAction::make($specificationAttributes);
    }
}
