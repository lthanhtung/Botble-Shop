<?php

namespace Botble\ProductManager\Http\Controllers;

use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\ProductManager\Http\Requests\ProductmanagerRequest;
use Botble\ProductManager\Models\Productmanager;
use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductManager\Tables\ProductmanagerTable;
use Botble\ProductManager\Forms\ProductmanagerForm;

class ProductmanagerController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans(trans('plugins/productmanager::productmanager.name')), route('productmanager.index'));
    }

    public function index(ProductmanagerTable $table)
    {
        $this->pageTitle(trans('plugins/productmanager::productmanager.name'));

        return $table->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/productmanager::productmanager.create'));

        return ProductmanagerForm::create()->renderForm();
    }

    public function store(ProductmanagerRequest $request)
    {
        $form = ProductmanagerForm::create()->setRequest($request);

        $form->save();

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('productmanager.index'))
            ->setNextUrl(route('productmanager.edit', $form->getModel()->getKey()))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit(Productmanager $productmanager)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $productmanager->name]));

        return ProductmanagerForm::createFromModel($productmanager)->renderForm();
    }

    public function update(Productmanager $productmanager, ProductmanagerRequest $request)
    {
        ProductmanagerForm::createFromModel($productmanager)
            ->setRequest($request)
            ->save();

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('productmanager.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    public function destroy(Productmanager $productmanager)
    {
        return DeleteResourceAction::make($productmanager);
    }
}
