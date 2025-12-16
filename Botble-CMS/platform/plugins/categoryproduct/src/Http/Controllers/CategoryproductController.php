<?php

namespace Botble\CategoryProduct\Http\Controllers;

use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\CategoryProduct\Http\Requests\CategoryproductRequest;
use Botble\CategoryProduct\Models\Categoryproduct;
use Botble\Base\Http\Controllers\BaseController;
use Botble\CategoryProduct\Tables\CategoryproductTable;
use Botble\CategoryProduct\Forms\CategoryproductForm;

class CategoryproductController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans(trans('plugins/categoryproduct::categoryproduct.name')), route('categoryproduct.index'));
    }

    public function index(CategoryproductTable $table)
    {
        $this->pageTitle(trans('plugins/categoryproduct::categoryproduct.name'));

        return $table->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/categoryproduct::categoryproduct.create'));

        return CategoryproductForm::create()->renderForm();
    }

    public function store(CategoryproductRequest $request)
    {
        $form = CategoryproductForm::create()->setRequest($request);

        $form->save();

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('categoryproduct.index'))
            ->setNextUrl(route('categoryproduct.edit', $form->getModel()->getKey()))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit(Categoryproduct $categoryproduct)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $categoryproduct->name]));

        return CategoryproductForm::createFromModel($categoryproduct)->renderForm();
    }

    public function update(Categoryproduct $categoryproduct, CategoryproductRequest $request)
    {
        CategoryproductForm::createFromModel($categoryproduct)
            ->setRequest($request)
            ->save();

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('categoryproduct.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    public function destroy(Categoryproduct $categoryproduct)
    {
        return DeleteResourceAction::make($categoryproduct);
    }
}
