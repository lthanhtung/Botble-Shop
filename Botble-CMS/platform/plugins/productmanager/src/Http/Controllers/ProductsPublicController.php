<?php

namespace Botble\ProductManager\Http\Controllers;

use Botble\CategoryProduct\Models\Categoryproduct;
use Botble\ProductManager\Models\Brands;
use Botble\ProductManager\Models\ProductAttributes;
use Botble\ProductManager\Models\ProductImages;
use Botble\ProductManager\Models\Products;
use Botble\Slug\Facades\SlugHelper;
use Botble\Theme\Facades\Theme;
use Illuminate\Http\Request;

class ProductsPublicController
{
    public function index(Request $request)
    {
        $query = Products::query();

        // --- Filter theo category ---
        if ($request->has('category')) {
            $slugInfo = SlugHelper::getSlug($request->category, SlugHelper::getPrefix(Categoryproduct::class), Categoryproduct::class);
            if ($slugInfo) {
                $category = Categoryproduct::find($slugInfo->reference_id);
                if ($category) {
                    $query->where('category_id', $category->id);
                }
            }
        }

        // --- Filter theo brand (hỗ trợ nhiều brand) ---
        if ($request->has('brand')) {
            $brandSlugs = $request->get('brand');

            // Chắc chắn là mảng
            if (!is_array($brandSlugs)) {
                $brandSlugs = [$brandSlugs];
            }

            $brandIds = [];

            foreach ($brandSlugs as $slug) {
                $slugInfo = SlugHelper::getSlug($slug, SlugHelper::getPrefix(Brands::class), Brands::class);
                if ($slugInfo) {
                    $brandIds[] = $slugInfo->reference_id;
                }
            }

            if (!empty($brandIds)) {
                $query->whereIn('brand_id', $brandIds);
            }
        }


        // --- Filter theo price ---
        $min = $request->get('min', 0);
        $max = $request->get('max', null);
        if ($max) {
            $query->whereBetween('price', [$min, $max]);
        } else {
            $query->where('price', '>=', $min);
        }

        // --- Filter theo attributes ---
        // --- Filter theo attributes (hỗ trợ nhiều giá trị cùng attribute) ---
        // --- Filter theo attributes (nhiều giá trị mỗi attribute) ---
        if ($request->has('attribute') && is_array($request->attribute)) {
            foreach ($request->attribute as $attributeId => $values) {
                if (!is_array($values)) {
                    $values = [$values];
                }

                // Lấy các attribute_value_id tương ứng với các giá trị
                $attributeValueIds = \Botble\ProductManager\Models\ProductAttributeValue::where('attribute_id', $attributeId)
                    ->whereIn('value', $values)
                    ->pluck('id');

                // Lấy product_id tương ứng
                $productIds = \Botble\ProductManager\Models\ProductVariantValue::whereIn('attribute_value_id', $attributeValueIds)
                    ->with('variant')
                    ->get()
                    ->pluck('variant.product_id')
                    ->unique();

                if ($productIds->isEmpty()) {
                    $productIds = \Botble\ProductManager\Models\ProductAttributeValue::whereIn('id', $attributeValueIds)
                        ->pluck('product_id')
                        ->unique();
                }

                // Gộp vào điều kiện lọc
                $query->whereIn('id', $productIds);
            }
        }

        // --- SORT (Sắp xếp) ---
        $sortBy = $request->get('sort-by');

        switch ($sortBy) {
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default:
                // mặc định sort theo mới nhất
                $query->orderBy('created_at', 'desc');
                break;
        }


        // --- Pagination ---
        $products = $query->paginate(12);

        $categories = Categoryproduct::all();
        $brands = Brands::all();
        $maxFilterPrice = Products::max('price');
        $attributes = \Botble\ProductManager\Models\ProductAttributes::with('values')->get();

        return Theme::scope('products', compact('products', 'categories', 'brands', 'maxFilterPrice', 'attributes'))->render();
    }

    public function show($slug)
    {
        $slugInfo = SlugHelper::getSlug($slug, SlugHelper::getPrefix(Products::class), Products::class);
        abort_unless($slugInfo, 404);

        $product = Products::with([
            'brand',
            'category',
            'images',
            'variants.values.attributeValue.attribute',
            'options.values', // 👈 thêm dòng này
            'variants' => function ($query) {
                $query->with(['values.attributeValue.attribute']);
            },
            'specifications.attribute'
        ])->findOrFail($slugInfo->reference_id);

        $productImages = $product->images;

        // Kiểm tra có dùng thuộc tính không
        $hasVariantAttributes = $product->variants->contains(function ($variant) {
            return $variant->values->count() > 0;
        });

        // Lấy variant mặc định
        $selectedVariant = $product->variants->first() ?? $product;

        // Chuẩn bị dữ liệu cho JS: variant + attributes + thumbnail
        $variantData = $product->variants->mapWithKeys(function ($variant) {
            $attrs = $variant->values->pluck('attributeValue.value', 'attributeValue.attribute.name')->toArray();
            return [$variant->id => [
                'id' => $variant->id, //Thêm dòng này
                'name' => $variant->name, // THÊM DÒNG NÀY
                'price' => $variant->price,
                'sku' => $variant->sku,
                'stock' => $variant->stock_quantity,
                'thumbnail' => $variant->thumbnail ? asset('storage/' . ltrim($variant->thumbnail, 'storage/')) : null,
                'attributes' => $attrs,
            ]];
        })->toArray();

        // Lấy danh sách thuộc tính dùng để chọn (nếu có)
        $attributesForSwatch = collect();
        if ($hasVariantAttributes) {
            $attributesForSwatch = ProductAttributes::whereHas('values.variantValues.variant', function ($q) use ($product) {
                $q->where('product_id', $product->id);
            })->with(['values' => function ($q) use ($product) {
                $q->whereHas('variantValues.variant', function ($qq) use ($product) {
                    $qq->where('product_id', $product->id);
                });
            }])->get()->map(function ($attr) {
                $attr->options = $attr->values->pluck('value', 'id')->unique()->values();
                return $attr;
            });
        }

        Theme::breadcrumb()
            ->add(__('Home'), route('public.index'))
            ->add($product->category?->name ?? __('Sản phẩm'), $product->category->url)
            ->add($product->name, '');

        return Theme::scope('product-detail', compact(
            'product',
            'productImages',
            'selectedVariant',
            'hasVariantAttributes',
            'variantData',
            'attributesForSwatch'
        ))->render();
    }

    public function byCategory($slug)
    {
        // 🔍 Lấy slug info cho category
        $slugInfo = SlugHelper::getSlug(
            $slug,
            SlugHelper::getPrefix(Categoryproduct::class),
            Categoryproduct::class
        );

        abort_unless($slugInfo, 404);

        // 🔹 Tìm category theo reference_id
        $category = Categoryproduct::findOrFail($slugInfo->reference_id);

        $products = Products::where('category_id', $category->id)->paginate(12);
        $categories = Categoryproduct::all();
        $brands = Brands::all();

        Theme::breadcrumb()
            ->add(__('Home'), route('public.index'))
            //            ->add(__('Danh mục'), '#')
            ->add(__('Danh mục'), route('public.products'))
            ->add($category->name, '');

        return Theme::scope('products', compact('products', 'categories', 'brands'))->render();
    }


    public function byBrand($slug)
    {
        // 🔍 Lấy slug info cho brand
        $slugInfo = SlugHelper::getSlug(
            $slug,
            SlugHelper::getPrefix(\Botble\ProductManager\Models\Brands::class),
            \Botble\ProductManager\Models\Brands::class
        );

        abort_unless($slugInfo, 404);

        // 🔹 Tìm brand theo reference_id
        $brand = Brands::findOrFail($slugInfo->reference_id);

        $products = Products::where('brand_id', $brand->id)->paginate(12);
        $categories = Categoryproduct::all();
        $brands = Brands::all();

        Theme::breadcrumb()
            ->add(__('Home'), route('public.index'))
            ->add(__('Thương hiệu'), route('public.products'))
            ->add($brand->name, '');

        return Theme::scope('products', compact('products', 'categories', 'brands'))->render();
    }


    public function byPrice(Request $request)
    {
        $min = $request->get('min', 0);
        $max = $request->get('max', null);

        $query = Products::query();
        $query->when($max, fn($q) => $q->whereBetween('price', [$min, $max]));
        $query->when(!$max, fn($q) => $q->where('price', '>=', $min));

        $products = $query->paginate(12);

        $categories = Categoryproduct::all();
        $brands = Brands::all();
        $maxFilterPrice = Products::max('price'); // ✅ để thanh kéo hiển thị đúng lại sau khi lọc

        return Theme::scope('products', compact('products', 'categories', 'brands', 'maxFilterPrice'))->render();
    }



    public function byAttribute(Request $request)
    {
        $attributeId = $request->get('attribute_id');
        $value = $request->get('value');

        if (!$attributeId || !$value) {
            abort(404);
        }

        // Tìm các attribute_value_id tương ứng
        $attributeValueIds = \Botble\ProductManager\Models\ProductAttributeValue::where('attribute_id', $attributeId)
            ->where('value', $value)
            ->pluck('id');

        // Tìm các sản phẩm có chứa attribute_value_id này qua variant
        $productIds = \Botble\ProductManager\Models\ProductVariantValue::whereIn('attribute_value_id', $attributeValueIds)
            ->with('variant') // đảm bảo variant có product_id
            ->get()
            ->pluck('variant.product_id')
            ->unique();

        // Nếu không có variant nào chứa thuộc tính đó, kiểm tra product gốc
        if ($productIds->isEmpty()) {
            $productIds = \Botble\ProductManager\Models\ProductAttributeValue::whereIn('id', $attributeValueIds)
                ->pluck('product_id')
                ->unique();
        }

        $products = Products::whereIn('id', $productIds)->paginate(12);
        $categories = Categoryproduct::all();
        $brands = Brands::all();
        $attributes = ProductAttributes::with('values')->get();

        Theme::breadcrumb()
            ->add(__('Home'), route('public.index'))
            ->add(__('Lọc theo thuộc tính'), route('public.products'))
            ->add(__('Kết quả lọc'), '');

        return Theme::scope('products', compact('products', 'categories', 'brands', 'attributes'))->render();
    }
}
