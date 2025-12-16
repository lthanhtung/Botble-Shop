<?php

namespace Botble\ProductManager\Http\Controllers;

use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\ProductManager\Http\Requests\ProductsRequest;

// use Botble\ProductManager\Models\productattributeproduct;
use Botble\ProductManager\Models\ProductAttributeProduct;
use Botble\ProductManager\Models\ProductAttributeValue;
use Botble\ProductManager\Models\ProductImages;
use Botble\ProductManager\Models\ProductOption;
use Botble\ProductManager\Models\ProductOptionValues;
use Botble\ProductManager\Models\Products;
use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductManager\Tables\ProductsTable;
use Botble\ProductManager\Forms\ProductsForm;
use Botble\ProductSpefication\Models\product_specifications;
use Illuminate\Support\Facades\DB;

class ProductsController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans(trans('plugins/productmanager::products.name')), route('products.index'));
    }

    public function index(ProductsTable $table)
    {
        $this->pageTitle(trans('plugins/productmanager::products.name'));

        return $table->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/productmanager::products.create'));

        return ProductsForm::create()->renderForm();
    }

    public function store(ProductsRequest $request)
    {
        $form = ProductsForm::create()->setRequest($request);

        $form->save();
        /** @var \Botble\ProductManager\Models\Products $product */

        $product = $form->getModel();

        if (!$product->sku) {
            $product->sku = $product->generateSku();
            //            $product->save();
        }
        //Cập nhâp stock status cho sản phẩm chính
        $product->stock_status = $product->stock_quantity > 0 ? 'In Stock' : 'Out of Stock';
        $product->save();
        // ========== Lưu ảnh ==========
        // Xử lý lưu ảnh vào bảng product_images
        $images = $request->input('images', []);

        // Nếu images là chuỗi JSON thì decode
        if (is_string($images)) {
            $images = json_decode($images, true) ?? [];
        }

        foreach ($images as $index => $image) {
            if (!$image) {
                continue;
            }

            // Lấy tên file từ đường dẫn
            //            $fileName = basename($image);

            //Chỉnh sửa
            // Bỏ dấu / ở đầu nếu có
            $cleanPath = ltrim($image, '/');
            // Nếu ảnh chưa có "storage/", thêm vào cho chuẩn
            if (!str_starts_with($cleanPath, 'storage/')) {
                $cleanPath = 'storage/' . $cleanPath;
            }

            \Botble\ProductManager\Models\ProductImages::create([
                'product_id' => $product->id,
                'variant_id' => null,
                'name' => 'Image ' . ($index + 1),
                //                'image_url' => 'storage/' . $fileName,
                'image_url' => $cleanPath,
                'is_primary' => $index === 0 ? 1 : 0, // ảnh đầu tiên là primary
                'status' => 'published',
            ]);
        }

        // ========== Lưu specifications ==========
        $specifications = $request->input('specifications', []);
        if (!empty($specifications)) {
            foreach ($specifications as $spec) {
                if (empty($spec['id']) || empty($spec['value'])) continue;
                product_specifications::updateOrCreate(
                    ['product_id' => $product->id, 'attribute_id' => $spec['id']],
                    ['value' => $spec['value'], 'status' => 'published']
                );
            }
        }

        // ========= Lưu variants ==========
        $variants = $request->input('variants', []);
        foreach ($variants as $v) {
            if (empty($v['sku']) || empty($v['name'])) continue;

            $variant = \Botble\ProductManager\Models\ProductVariants::create([
                'product_id' => $product->id,
                'name' => $v['name'],
                'sku' => $v['sku'],
                'price' => $v['price'] ?? 0,
                'stock_quantity' => $v['stock_quantity'] ?? 0,
                'thumbnail' => $v['thumbnail'] ?? null,
                'status' => $v['status'] ?? 1,
                'stock_status' => ($v['stock_quantity'] ?? 0) > 0 ? 'In Stock' : 'Out of Stock',
            ]);

            // Lưu attribute cho biến thể
            if (!empty($v['attributes'])) {
                foreach ($v['attributes'] as $attrRow) {
                    // Kiểm tra tổ hợp có bị thiếu không
                    if (in_array(null, $attrRow, true)) {
                        continue; // bỏ qua tổ hợp chưa chọn đủ
                    }
                    // Nếu đủ thì lưu
                    foreach ($attrRow as $attrValueId) {
                        if ($attrValueId) {
                            \Botble\ProductManager\Models\ProductVariantValue::create([
                                'variant_id' => $variant->id,
                                'attribute_value_id' => $attrValueId,
                            ]);
                        }
                    }
                }
            }
        }

        // ========= Lưu product options ==========
        $options = $request->input('options', []);
        if (!empty($options)) {
            foreach ($options as $opt) {
                if (empty($opt['name']) || empty($opt['type']) || $opt['type'] == 'N/A') continue;

                // Tạo option
                $optionModel = \Botble\ProductManager\Models\ProductOption::create([
                    'name' => $opt['name'],
                    'option_type' => $opt['type'],
                    'required' => isset($opt['is_required']) ? 1 : 0,
                    'status' => 'published',
                ]);

                // Tạo option values
                if (!empty($opt['values']) && is_array($opt['values'])) {
                    foreach ($opt['values'] as $val) {
                        if (empty($val['option_value'])) continue;

                        $optionValueModel = \Botble\ProductManager\Models\ProductOptionValues::create([
                            'option_id' => $optionModel->id,
                            'value' => $val['option_value'],
                            'affect_price' => $val['affect_price'] ?? 0,
                            'affect_type' => $val['affect_type'] ?? 0,
                            'order' => $val['order'] ?? 0,
                        ]);

                        // Map product -> option -> option_value
                        DB::table('product_has_options')->insert([
                            'product_id' => $product->id,
                            'option_id' => $optionModel->id,
                            'option_value_id' => $optionValueModel->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }


        //         dd($request->all());

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('products.index'))
            ->setNextUrl(route('products.edit', $form->getModel()->getKey()))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit(Products $products)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $products->name]));
        $products->load([
            'variants.values.attributeValue.attribute'
        ]);

        return ProductsForm::createFromModel($products)->renderForm();
    }

    public function update(Products $products, ProductsRequest $request)
    {
        $form = ProductsForm::createFromModel($products)
            ->setRequest($request);

        $form->save();

        $product = $form->getModel();

        if (!$product->sku) {
            $product->sku = $product->generateSku();
            //            $product->save();
        }

        // Cập nhật stock_status cho sản phẩm chính
        $product->stock_status = $product->stock_quantity > 0 ? 'In Stock' : 'Out of Stock';
        $product->save();


        // Lấy danh sách ảnh hiện có trong DB (đường dẫn tương ứng với 'image_url')
        $existingImages = $product->images()->pluck('image_url', 'id')->toArray();

        // Lấy danh sách ảnh gửi từ form
        $images = $request->input('images', []);
        if (is_string($images)) {
            $images = json_decode($images, true) ?? [];
        }
        $images = array_filter($images, fn($img) => !empty($img));

        // Chuẩn hóa đường dẫn để so sánh chính xác
        $normalizedImages = array_map(function ($img) {
            $cleanPath = ltrim($img, '/');
            if (!str_starts_with($cleanPath, 'storage/')) {
                $cleanPath = 'storage/' . $cleanPath;
            }
            return $cleanPath;
        }, $images);

        // ✅ 1. Xóa ảnh không còn trong danh sách mới
        $imagesToDelete = [];
        foreach ($existingImages as $id => $path) {
            if (!in_array($path, $normalizedImages)) {
                $imagesToDelete[] = $id;
            }
        }
        if (!empty($imagesToDelete)) {
            ProductImages::whereIn('id', $imagesToDelete)->delete();
        }

        // ✅ 2. Thêm ảnh mới (nếu chưa có)
        foreach ($normalizedImages as $index => $image) {
            if (in_array($image, $existingImages)) continue;

            ProductImages::create([
                'product_id' => $product->id,
                'variant_id' => null,
                'name' => 'Image ' . ($index + 1),
                'image_url' => $image,
                'is_primary' => 0,
                'status' => 'published',
            ]);
        }


        // ========== Lưu specifications ==========
        // Xóa quan hệ cũ
        product_specifications::where('product_id', $product->id)->delete();

        $specifications = $request->input('specifications', []);

        //        dd($request->input('specifications',[]));

        if (!empty($specifications)) {
            foreach ($specifications as $spec) {
                if (empty($spec['id']) || empty($spec['value'])) continue;

                product_specifications::create([
                    'product_id' => $product->id,
                    'attribute_id' => $spec['id'],
                    'value' => $spec['value'],
                    'status' => 'published',
                ]);
            }
        }

        // ========= Lưu variants ==========
        // Xóa variants cũ
        $product->variants()->delete();
        $variants = $request->input('variants', []);
        foreach ($variants as $v) {
            if (empty($v['sku']) || empty($v['name'])) continue;

            $variant = \Botble\ProductManager\Models\ProductVariants::create([
                'product_id' => $product->id,
                'name' => $v['name'],
                'sku' => $v['sku'],
                'price' => $v['price'] ?? 0,
                'stock_quantity' => $v['stock_quantity'] ?? 0,
                'thumbnail' => $v['thumbnail'] ?? null,
                'status' => $v['status'] ?? 1,
                'stock_status' => ($v['stock_quantity'] ?? 0) > 0 ? 'In Stock' : 'Out of Stock',
            ]);

            if (!empty($v['attributes'])) {
                foreach ($v['attributes'] as $attrRow) {
                    // Kiểm tra tổ hợp có bị thiếu không
                    if (in_array(null, $attrRow, true)) {
                        continue; // bỏ qua tổ hợp chưa chọn đủ
                    }
                    // Nếu đủ thì lưu
                    foreach ($attrRow as $attrValueId) {
                        if ($attrValueId) {
                            \Botble\ProductManager\Models\ProductVariantValue::create([
                                'variant_id' => $variant->id,
                                'attribute_value_id' => $attrValueId,
                            ]);
                        }
                    }
                }
            }
        }
        // ========= Lưu Options =========

        // Lấy các option cũ của sản phẩm
        $productOptionIds = DB::table('product_has_options')
            ->where('product_id', $product->id)
            ->pluck('option_id')
            ->toArray();

        // Xóa liên kết cũ giữa product và option/option_value
        DB::table('product_has_options')->where('product_id', $product->id)->delete();

        // Kiểm tra và xóa option + option_values nếu không còn sản phẩm khác gắn
        foreach ($productOptionIds as $optionId) {
            $otherProductsCount = DB::table('product_has_options')
                ->where('option_id', $optionId)
                ->count();

            if ($otherProductsCount === 0) {
                // Xóa option_values
                ProductOptionValues::where('option_id', $optionId)->delete();
                // Xóa option
                ProductOption::where('id', $optionId)->delete();
            }
        }

        // Lấy data options mới từ request
        $options = $request->input('options', []);
        if (!empty($options)) {
            foreach ($options as $opt) {
                if (empty($opt['name']) || empty($opt['type']) || $opt['type'] == 'N/A') continue;

                // Tạo option mới
                $optionModel = ProductOption::create([
                    'name' => $opt['name'],
                    'option_type' => $opt['type'],
                    'required' => isset($opt['is_required']) ? 1 : 0,
                    'status' => 'published',
                ]);

                // Tạo option values mới và map với product
                if (!empty($opt['values']) && is_array($opt['values'])) {
                    foreach ($opt['values'] as $val) {
                        if (empty($val['option_value'])) continue;

                        $optionValueModel = \Botble\ProductManager\Models\ProductOptionValues::create([
                            'option_id' => $optionModel->id,
                            'value' => $val['option_value'],
                            'affect_price' => $val['affect_price'] ?? 0,
                            'affect_type' => $val['affect_type'] ?? 0,
                            'order' => $val['order'] ?? 0,
                        ]);

                        // Map product -> option -> option_value
                        DB::table('product_has_options')->insert([
                            'product_id' => $product->id,
                            'option_id' => $optionModel->id,
                            'option_value_id' => $optionValueModel->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }


        // dd($request->variants);


        return $this
            ->httpResponse()
            ->setPreviousUrl(route('products.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }


    public function destroy(Products $products)
    {
        return DeleteResourceAction::make($products);
    }
}
