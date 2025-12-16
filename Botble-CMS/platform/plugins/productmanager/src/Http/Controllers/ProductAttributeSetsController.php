<?php

namespace Botble\ProductManager\Http\Controllers;

use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\ProductManager\Http\Requests\ProductAttributeSetsRequest;
use Botble\ProductManager\Models\ProductAttributeSets;
use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductManager\Tables\ProductAttributeSetsTable;
use Botble\ProductManager\Forms\ProductAttributeSetsForm;

class ProductAttributeSetsController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans(trans('plugins/productmanager::product_attribute_sets.name')), route('product_attribute_sets.index'));
    }

    public function index(ProductAttributeSetsTable $table)
    {
        $this->pageTitle(trans('plugins/productmanager::product_attribute_sets.name'));

        return $table->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/productmanager::product_attribute_sets.create'));

        return ProductAttributeSetsForm::create()->renderForm();
    }

    public function store(ProductAttributeSetsRequest $request)
    {
        $form = ProductAttributeSetsForm::create()->setRequest($request);

        $form->save();

        /** @var ProductAttributeSets $set */
        $set = $form->getModel();

        // lưu vào bảng trung gian
        if ($request->has('attributes')) {
            $set->attributes()->sync($request->input('attributes', []));
        }

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('product_attribute_sets.index'))
            ->setNextUrl(route('product_attribute_sets.edit', $form->getModel()->getKey()))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit(ProductAttributeSets $productAttributeSets)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $productAttributeSets->name]));

        return ProductAttributeSetsForm::createFromModel($productAttributeSets)->renderForm();
    }

    public function update(ProductAttributeSets $productAttributeSets, ProductAttributeSetsRequest $request)
    {
        $form =  ProductAttributeSetsForm::createFromModel($productAttributeSets)
            ->setRequest($request);
        $form->save();
        $set = $form->getModel();
        // update bảng trung gian
        if ($request->has('attributes')) {
            $set->attributes()->sync($request->input('attributes', []));
        }



        return $this
            ->httpResponse()
            ->setPreviousUrl(route('product_attribute_sets.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    public function destroy(ProductAttributeSets $productAttributeSets)
    {
        return DeleteResourceAction::make($productAttributeSets);
    }
}
