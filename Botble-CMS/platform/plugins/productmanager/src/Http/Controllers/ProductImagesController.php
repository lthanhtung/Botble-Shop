<?php

namespace Botble\ProductManager\Http\Controllers;

use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\ProductManager\Http\Requests\ProductImagesRequest;
use Botble\ProductManager\Models\ProductImages;
use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductManager\Tables\ProductImagesTable;
use Botble\ProductManager\Forms\ProductImagesForm;

class ProductImagesController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans(trans('plugins/productmanager::product_images.name')), route('product_images.index'));
    }

    public function index(ProductImagesTable $table)
    {
        $this->pageTitle(trans('plugins/productmanager::product_images.name'));

        return $table->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/productmanager::product_images.create'));

        return ProductImagesForm::create()->renderForm();
    }

    public function store(ProductImagesRequest $request)
    {
        $form = ProductImagesForm::create()->setRequest($request);

        $form->save();

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('product_images.index'))
            ->setNextUrl(route('product_images.edit', $form->getModel()->getKey()))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit(ProductImages $productImages)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $productImages->name]));

        return ProductImagesForm::createFromModel($productImages)->renderForm();
    }

    public function update(ProductImages $productImages, ProductImagesRequest $request)
    {
        ProductImagesForm::createFromModel($productImages)
            ->setRequest($request)
            ->save();

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('product_images.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    public function destroy(ProductImages $productImages)
    {
        return DeleteResourceAction::make($productImages);
    }
}
