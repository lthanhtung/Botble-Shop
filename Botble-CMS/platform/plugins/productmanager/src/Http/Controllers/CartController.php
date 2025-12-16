<?php

namespace Botble\ProductManager\Http\Controllers;

use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductManager\Cart\Cart;
use Botble\ProductManager\Models\Products;
//use Botble\ProductManager\Models\ProductOptionValue;
use Botble\ProductManager\Models\ProductOptionValues;
use Botble\Theme\Facades\Theme;
use Illuminate\Http\Request;

class CartController extends BaseController
{
    //    public function add(Request $request)
    //    {
    //        $productId = $request->input('id');
    //        $product = Products::find($productId);
    //        if (!$product) {
    //            return response()->json([
    //                'error' => true,
    //                'message' => 'Sản phẩm không tồn tại.'
    //            ]);
    //        }
    //
    //        // Xác định variant
    //        $variantId = $request->input('variant_id') ?? $product->variants->first()?->id ?? $product->id;
    //        $variant = $product->variants->firstWhere('id', $variantId);
    //        $item = $variant ?? $product;
    //
    //        $qty = max(1, (int)$request->input('qty', 1));
    //
    //        if ($item->stock_quantity < $qty) {
    //            return response()->json([
    //                'error' => true,
    //                'message' => 'Số lượng không đủ.'
    //            ]);
    //        }
    //
    //        // Tính giá + options
    //        $price = (float)$item->price;
    //        $optionsInput = $request->input('options', []);
    //
    //        foreach ($optionsInput as $optionId => $valueIds) {
    //            if (!is_array($valueIds)) $valueIds = [$valueIds];
    //            foreach ($valueIds as $valueId) {
    //                $optValue = ProductOptionValues::find($valueId);
    //                if ($optValue && $optValue->affect_price > 0) {
    //                    $add = $optValue->affect_type == 1
    //                        ? ($price * $optValue->affect_price) / 100
    //                        : $optValue->affect_price;
    //                    $price += $add;
    //                }
    //            }
    //        }
    //
    //        // Format options để hiển thị
    //        $displayOptions = [];
    //        foreach ($optionsInput as $optionId => $valueIds) {
    //            if (!is_array($valueIds)) $valueIds = [$valueIds];
    //            $opt = \Botble\ProductManager\Models\ProductOption::find($optionId);
    //            $values = ProductOptionValues::whereIn('id', $valueIds)->pluck('value')->implode(', ');
    //            if ($opt && $values) {
    //                $displayOptions[] = $opt->name . ': ' . $values;
    //            }
    //        }
    //
    //        // === KIỂM TRA ĐÃ CÓ TRONG GIỎ CHƯA? ===
    //        $existingRowId = null;
    //        foreach (Cart::content() as $rowId => $cartItem) {
    //            if ($cartItem['id'] == $item->id) {
    //                $existingRowId = $rowId;
    //                break;
    //            }
    //        }
    //
    //        if ($existingRowId) {
    //            $currentItem = Cart::get()[$existingRowId];
    //            Cart::update($existingRowId, $currentItem['qty'] + $qty);
    //        } else {
    //            // Tên hiển thị
    //            $displayName = $product->name;
    //            if ($variant && $variant->name) {
    //                $displayName .= ' - ' . $variant->name; // hoặc dùng ()
    //            }
    //
    //
    //            Cart::add(
    //                $item->id,
    //                $item->name ?? $product->name,
    //                $price,
    //                $qty,
    //                [
    //                    'variant_id' => $variantId,
    //                    'variant_name' => $item->name,
    //                    'image' => $item->thumbnail ?? ($product->images->first()?->url ?? null),
    //                    'attributes' => $displayOptions
    //                ]
    //            );
    //        }
    //
    //        return response()->json([
    //            'error' => false,
    //            'message' => 'Đã thêm vào giỏ hàng!',
    //            'data' => [
    //                'count' => Cart::count(),
    //                'html' => Theme::partial('cart')
    //            ]
    //        ]);
    //    }

    public function add(Request $request)
    {
        $productId = $request->input('id');
        $product = Products::find($productId);

        //        dd($request->all());
        if (!$product) {
            return response()->json([
                'error' => true,
                'message' => 'Sản phẩm không tồn tại.'
            ]);
        }

        // Xác định variant
        $variantId = $request->input('variant_id') ?? $product->variants->first()?->id ?? null;
        $variant = $product->variants->firstWhere('id', $variantId);
        $item = $variant ?? $product;

        $qty = max(1, (int)$request->input('qty', 1));

        if ($item->stock_quantity < $qty) {
            return response()->json([
                'error' => true,
                'message' => 'Số lượng không đủ.'
            ]);
        }

        // Tính giá + options
        $price = (float)$item->price;
        $optionsInput = $request->input('options', []);

        foreach ($optionsInput as $optionId => $valueIds) {
            if (!is_array($valueIds)) $valueIds = [$valueIds];
            foreach ($valueIds as $valueId) {
                $optValue = ProductOptionValues::find($valueId);
                if ($optValue && $optValue->affect_price > 0) {
                    $add = $optValue->affect_type == 1
                        ? ($price * $optValue->affect_price) / 100
                        : $optValue->affect_price;
                    $price += $add;
                }
            }
        }

        // Format options để hiển thị
        //        $displayOptions = [];
        //        foreach ($optionsInput as $optionId => $valueIds) {
        //            if (!is_array($valueIds)) $valueIds = [$valueIds];
        //            $opt = \Botble\ProductManager\Models\ProductOption::find($optionId);
        //            $values = ProductOptionValues::whereIn('id', $valueIds)->pluck('value')->implode(', ');
        //            if ($opt && $values) {
        //                $displayOptions[] = $opt->name . ': ' . $values;
        //            }
        //        }
        $displayOptions = [];
        foreach ($optionsInput as $optionId => $valueIds) {

            if (!is_array($valueIds)) $valueIds = [$valueIds];

            $opt = \Botble\ProductManager\Models\ProductOption::find($optionId);

            foreach ($valueIds as $valueId) {
                $value = ProductOptionValues::find($valueId);

                if ($opt && $value) {

                    // Tính giá cộng thêm cho từng option value
                    $increase = 0;
                    if ($value->affect_price > 0) {
                        $increase = $value->affect_type == 1
                            ? ($item->price * $value->affect_price) / 100
                            : $value->affect_price;
                    }

                    // Lưu dạng structured để view dễ hiển thị
                    $displayOptions[] = [
                        'name' => $opt->name,
                        'value' => $value->value,
                        'price' => $increase,
                    ];
                }
            }
        }


        //        // Kiểm tra đã có trong giỏ chưa
        //        $existingRowId = null;
        //        foreach (Cart::content() as $rowId => $cartItem) {
        //            if ($cartItem['id'] == $item->id) {
        //                $existingRowId = $rowId;
        //                break;
        //            }
        //        }
        // Tên hiển thị sản phẩm
        $displayName = $product->name;
        //        $variantName = $variant->name;
        $variantName = $variant->name ?? null;   // gọn, an toàn

        // Tạo rowId giống logic trong Cart::add
        $expectedRowId = md5($item->id . serialize([
            'product_id' => $product->id,
            'product_url' => $product->url,
            'variant_id' => $variantId,
            'variant_name' => $variantName,
            'image' => $item->thumbnail ?? ($product->images->first()?->url ?? null),
            'attributes' => $displayOptions
        ]));

        $existingRowId = null;
        if (isset(Cart::get()[$expectedRowId])) {
            $existingRowId = $expectedRowId;
        }



        if ($variant && $variant->name) {
            $variantName = $variant->name;
        }

        if ($existingRowId) {
            $currentItem = Cart::get()[$existingRowId];
            Cart::update($existingRowId, $currentItem['qty'] + $qty);
        } else {
            Cart::add(
                $item->id,
                $displayName, // tên hiển thị đầy đủ
                $price,
                $qty,
                [
                    'product_id' => $product->id,
                    'product_url' => $product->url,
                    'variant_id' => $variantId,
                    'variant_name' => $variantName,
                    'image' => $item->thumbnail ?? ($product->images->first()?->url ?? null),
                    'attributes' => $displayOptions
                ]
            );
        }

        return response()->json([
            'error' => false,
            'message' => 'Đã thêm vào giỏ hàng!',
            'data' => [
                'count' => Cart::count(),
                'html' => Theme::partial('cart')
            ]
        ]);
    }

    // 'next_url' => $request->has('checkout') ? route('public.checkout') : null
    public function ajaxCart()
    {
        return response()->json([
            'error' => false,
            'data' => [
                'count' => Cart::count(),
                // 'html' => view('themes.martfury.partials.cart-dropdown')->render()
                'html' => Theme::partial('cart')
            ]
        ]);
    }

    public function show()
    {
        return Theme::scope('ecommerce.cart')->render();
    }

    public function update(Request $request)
    {
        $items = $request->input('items', []);

        foreach ($items as $rowId => $itemData) {

            $qty = max(1, (int)($itemData['qty'] ?? 1));

            if (!isset(Cart::get()[$rowId])) {
                return response()->json([
                    'error' => true,
                    'message' => 'Sản phẩm không tồn tại trong giỏ.',
                    'data' => ['count' => Cart::get()[$rowId]['qty'] ?? 1]
                ]);
            }

            // Kiểm tra tồn kho
            $item = Cart::get()[$rowId];
            $product = Products::find($item['options']['product_id']);

            if ($product && $product->stock_quantity < $qty) {
                return response()->json([
                    'error' => true,
                    'message' => 'Không đủ tồn kho.',
                    'data' => ['count' => $item['qty']]
                ]);
            }

            Cart::update($rowId, $qty);
        }

        return response()->json([
            'error' => false,
            'message' => 'Cập nhật giỏ hàng thành công!'
        ]);
    }


    public function remove(Request $request)
    {
        Cart::remove($request->input('rowId'));
        return response()->json([
            'error' => false,
            'message' => _("Xóa sản phẩm thành công"),
            'data' => [
                'count' => Cart::count(),
                'html' => Theme::partial('cart')
            ]
        ]);
    }
}
