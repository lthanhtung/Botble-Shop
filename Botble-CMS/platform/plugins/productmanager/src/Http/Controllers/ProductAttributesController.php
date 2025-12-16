<?php

namespace Botble\ProductManager\Http\Controllers;

use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\ProductManager\Http\Requests\ProductAttributesRequest;
use Botble\ProductManager\Models\ProductAttributes;
use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductManager\Models\ProductAttributeValue;
use Botble\ProductManager\Tables\ProductAttributesTable;
use Botble\ProductManager\Forms\ProductAttributesForm;
use Illuminate\Support\Facades\DB;

class ProductAttributesController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans(trans('plugins/productmanager::product_attributes.name')), route('product_attributes.index'));
    }

    public function index(ProductAttributesTable $table)
    {
        $this->pageTitle(trans('plugins/productmanager::product_attributes.name'));

        return $table->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/productmanager::product_attributes.create'));

        return ProductAttributesForm::create()->renderForm();
    }

    public function store(ProductAttributesRequest $request)
    {
        $form = ProductAttributesForm::create()->setRequest($request);

        $form->save();

        $attribute = $form->getModel();
        //Lưu các giá trị attribute
        $values = $request->input('value_name', []); // từ form input name="value_name"

        if (!empty($values)) {
            foreach ($values as $value) {
                if (trim($value) === '') continue;

                ProductAttributeValue::create([
                    'attribute_id' => $attribute->id,
                    'product_id' => null,
                    'value' => $value,
                ]);
            }
        }

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('product_attributes.index'))
            ->setNextUrl(route('product_attributes.edit', $form->getModel()->getKey()))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit(ProductAttributes $productAttributes)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $productAttributes->name]));

        return ProductAttributesForm::createFromModel($productAttributes)->renderForm();
    }

    public function update(ProductAttributes $productAttributes, ProductAttributesRequest $request)
    {
        ProductAttributesForm::createFromModel($productAttributes)
            ->setRequest($request)
            ->save();
        //Xử lý danh sách các value attribute
        $oldValues = $productAttributes->values()->get();
        $newValues = $request->input('value_name', []);
        //Lấy danh sách tên giá trị có trong database
        $oldValuesName = $oldValues->pluck('value')->toArray();
//        dd($request->input('value_name'));


        //Xóa những value không còn trên form
        foreach ($oldValues as $oldValue) {
            if (!in_array($oldValue->value, $newValues)) {
                //kiểm tra xem value có đang được dùng trong product variant value
                $inUse = DB::table('product_variant_values')
                    ->where('attribute_value_id', $oldValue->id)
                    ->exists();
                if (!$inUse) {
                    $oldValue->delete();
                }
            }
        }
        //Thêm những giá trị mới có trong form mà chưa có trong DB
        foreach ($newValues as $value) {
            if (!in_array($value, $oldValuesName)) {
                $productAttributes->values()->create([
                    'value' => $value,
                ]);
            }
        }

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('product_attributes.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    public function destroy(ProductAttributes $productAttributes)
    {
        return DeleteResourceAction::make($productAttributes);
    }
}
