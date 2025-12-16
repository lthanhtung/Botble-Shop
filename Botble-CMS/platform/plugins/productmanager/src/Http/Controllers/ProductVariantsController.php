<?php

namespace Botble\ProductManager\Http\Controllers;

use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\ProductManager\Http\Requests\ProductVariantsRequest;
use Botble\ProductManager\Models\ProductVariants;
use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductManager\Tables\ProductVariantsTable;
use Botble\ProductManager\Forms\ProductVariantsForm;

class ProductVariantsController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans(trans('plugins/productmanager::product_variants.name')), route('product_variants.index'));
    }

    public function index(ProductVariantsTable $table)
    {
        $this->pageTitle(trans('plugins/productmanager::product_variants.name'));

        return $table->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/productmanager::product_variants.create'));

        return ProductVariantsForm::create()->renderForm();
    }

    public function store(ProductVariantsRequest $request)
    {
        $form = ProductVariantsForm::create()->setRequest($request);

        $form->save();

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('product_variants.index'))
            ->setNextUrl(route('product_variants.edit', $form->getModel()->getKey()))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit(ProductVariants $productVariants)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $productVariants->name]));

        return ProductVariantsForm::createFromModel($productVariants)->renderForm();
    }

    public function update(ProductVariants $productVariants, ProductVariantsRequest $request)
    {
        ProductVariantsForm::createFromModel($productVariants)
            ->setRequest($request)
            ->save();

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('product_variants.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    public function destroy(ProductVariants $productVariants)
    {
        return DeleteResourceAction::make($productVariants);
    }
}
