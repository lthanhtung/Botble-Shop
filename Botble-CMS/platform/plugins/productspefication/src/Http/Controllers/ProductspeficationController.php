<?php

namespace Botble\ProductSpefication\Http\Controllers;

use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\ProductSpefication\Http\Requests\ProductspeficationRequest;
use Botble\ProductSpefication\Models\Productspefication;
use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductSpefication\Tables\ProductspeficationTable;
use Botble\ProductSpefication\Forms\ProductspeficationForm;

class ProductspeficationController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans(trans('plugins/productspefication::productspefication.name')), route('productspefication.index'));
    }

    public function index(ProductspeficationTable $table)
    {
        $this->pageTitle(trans('plugins/productspefication::productspefication.name'));

        return $table->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/productspefication::productspefication.create'));

        return ProductspeficationForm::create()->renderForm();
    }

    public function store(ProductspeficationRequest $request)
    {
        $form = ProductspeficationForm::create()->setRequest($request);

        $form->save();

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('productspefication.index'))
            ->setNextUrl(route('productspefication.edit', $form->getModel()->getKey()))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit(Productspefication $productspefication)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $productspefication->name]));

        return ProductspeficationForm::createFromModel($productspefication)->renderForm();
    }

    public function update(Productspefication $productspefication, ProductspeficationRequest $request)
    {
        ProductspeficationForm::createFromModel($productspefication)
            ->setRequest($request)
            ->save();

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('productspefication.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    public function destroy(Productspefication $productspefication)
    {
        return DeleteResourceAction::make($productspefication);
    }
}
