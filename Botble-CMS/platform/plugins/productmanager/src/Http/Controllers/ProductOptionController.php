<?php

namespace Botble\ProductManager\Http\Controllers;

use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\ProductManager\Http\Requests\ProductOptionRequest;
use Botble\ProductManager\Models\ProductOption;
use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductManager\Tables\ProductOptionTable;
use Botble\ProductManager\Forms\ProductOptionForm;

class ProductOptionController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans(trans('plugins/productmanager::product_option.name')), route('product_option.index'));
    }

    public function index(ProductOptionTable $table)
    {
        $this->pageTitle(trans('plugins/productmanager::product_option.name'));

        return $table->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/productmanager::product_option.create'));

        return ProductOptionForm::create()->renderForm();
    }

    public function store(ProductOptionRequest $request)
    {
        $form = ProductOptionForm::create()->setRequest($request);

        $form->save();

        /** @var ProductOption $option */
        $option = $form->getModel();

        // Nếu là loại có nhiều lựa chọn
        if (in_array($request->input('option_type'), ['Dropdown', 'Checkbox', 'Radio'])) {
            $values = $request->input('options', []);
            foreach ($values as $value) {
                $option->values()->create([
                    'is_primary' => 1,
                    'value' => $value['option_value'] ?? '',
                    'affect_price' => $value['affect_price'] ?? 0,
                    'affect_type' => $value['affect_type'] ?? 0,
                    'order' => $value['order'] ?? 0,
                ]);
            }
        }

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('product_option.index'))
            ->setNextUrl(route('product_option.edit', $form->getModel()->getKey()))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit(ProductOption $productOption)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $productOption->name]));

        return ProductOptionForm::createFromModel($productOption)->renderForm();
    }

    public function update(ProductOption $productOption, ProductOptionRequest $request)
    {
        ProductOptionForm::createFromModel($productOption)
            ->setRequest($request)
            ->save();

        $inputValues = collect($request->input('options', []));

        $keepIds = $inputValues->pluck('id')->filter()->all();

        // Xóa những giá trị không còn
        $productOption->values()->whereNotIn('id', $keepIds)->delete();

        foreach ($inputValues as $value) {
            if (!empty($value['id'])) {
                // Cập nhật giá trị có sẵn
                $productOption->values()
                    ->where('id', $value['id'])
                    ->update([
                        'is_primary' => 1,
                        'value' => $value['option_value'] ?? '',
                        'affect_price' => $value['affect_price'] ?? 0,
                        'affect_type' => $value['affect_type'] ?? 0,
                        'order' => $value['order'] ?? 0,
                    ]);
            } else {
                // Thêm mới
                $productOption->values()->create([
                    'is_primary' => 1,
                    'value' => $value['option_value'] ?? '',
                    'affect_price' => $value['affect_price'] ?? 0,
                    'affect_type' => $value['affect_type'] ?? 0,
                    'order' => $value['order'] ?? 0,
                ]);
            }
        }


        return $this
            ->httpResponse()
            ->setPreviousUrl(route('product_option.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    public function destroy(ProductOption $productOption)
    {
        return DeleteResourceAction::make($productOption);
    }
}
