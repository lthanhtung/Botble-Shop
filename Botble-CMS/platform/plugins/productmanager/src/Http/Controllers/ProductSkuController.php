<?php

namespace Botble\ProductManager\Http\Controllers;

use Botble\Base\Facades\PageTitle;
use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\ProductManager\Http\Requests\ProductSkuRequest;
use Botble\ProductManager\Models\ProductSku;
use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductManager\Tables\ProductSkuTable;
use Botble\ProductManager\Forms\ProductSkuForm;

class ProductSkuController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans('plugins/productmanager::product_sku.name'), route('product_sku.index'));
    }

    /**
     * Khi vào /admin/product_skus -> nếu có bản ghi thì vào form edit, chưa có thì vào form create.
     */
    public function index(ProductSkuTable $table)
    {
        PageTitle::setTitle('Nhập công thức SKU tự sinh');

        $sku = ProductSku::first();

        if ($sku) {
            // Nếu đã có 1 bản ghi -> vào trang chỉnh sửa
            return redirect()->route('product_sku.edit', $sku->id);
        }

        // Nếu chưa có thì vào form tạo mới
        return redirect()->route('product_sku.create');
    }

    /**
     * Hiển thị form tạo công thức SKU (chỉ gọi khi chưa có bản ghi)
     */
    public function create()
    {
        $this->pageTitle('Tạo công thức SKU');

        // Khi tạo mới thì form submit về route store
        return ProductSkuForm::create()
            ->setUrl(route('product_sku.create.store'))
            ->renderForm();
    }

    /**
     * Lưu công thức SKU mới (chỉ chạy 1 lần khi chưa có bản ghi)
     */
    public function store(ProductSkuRequest $request)
    {
        $form = ProductSkuForm::create()->setRequest($request);
        $form->save();

        return redirect()
            ->route('product_sku.index')
            ->with('success', 'Đã lưu công thức SKU thành công!');
    }

    /**
     * Hiển thị form chỉnh sửa công thức SKU (nếu đã có bản ghi)
     */
    public function edit(ProductSku $productSku)
    {
        $this->pageTitle('Chỉnh sửa công thức SKU');

        // Khi sửa thì form submit về route update
        return ProductSkuForm::createFromModel($productSku)
            ->setUrl(route('product_sku.edit.update', $productSku->id))
            ->renderForm();
    }

    /**
     * Cập nhật lại công thức SKU (khi nhấn lưu trong form edit)
     */
    public function update(ProductSku $productSku, ProductSkuRequest $request)
    {
        ProductSkuForm::createFromModel($productSku)
            ->setRequest($request)
            ->save();

        return redirect()
            ->route('product_sku.index')
            ->with('success', 'Đã cập nhật công thức SKU thành công!');
    }

    /**
     * (Không cần thường dùng)
     */
    public function destroy(ProductSku $productSku)
    {
        return DeleteResourceAction::make($productSku);
    }
}
