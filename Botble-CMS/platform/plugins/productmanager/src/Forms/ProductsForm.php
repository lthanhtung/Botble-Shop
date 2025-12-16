<?php

namespace Botble\ProductManager\Forms;

use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\Fields\EditorField;
use Botble\Base\Forms\Fields\HtmlField;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\Fields\MediaImagesField;
use Botble\Base\Forms\Fields\NumberField;
use Botble\Base\Forms\Fields\RepeaterField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\ProductManager\Http\Requests\ProductsRequest;
use Botble\ProductManager\Models\Brands;
use Botble\ProductManager\Models\ProductAttributes;
use Botble\ProductManager\Models\Products;
use Botble\ProductManager\Models\ProductAttributeValue;

class ProductsForm extends FormAbstract
{
    public function setup(): void
    {
        $product = $this->getModel();

        $this
            ->model(Products::class)
            ->setValidatorClass(ProductsRequest::class)

            // Tên sản phẩm
            ->add('name', TextField::class, NameFieldOption::make()->required())

            // Mô tả ngắn
            ->add('short_description', EditorField::class, [
                'label' => __('Short Description'),
                'attr' => [
                    'rows' => 3,
                    'placeholder' => __('Enter short description'),
                ],
            ])

            // Mô tả chi tiết
            ->add('description', EditorField::class)

            // Giá
            ->add('price', NumberField::class, [
                'label' => __('Price'),
                'attr' => [
                    'placeholder' => __('Enter product price'),
                ],
                'required' => true,
            ]);



//            //Thuộc tính sản phẩm
//        $this->add('custom_attributes', SelectField::class, [
//            'label' => __('Custom Attributes'),
//            'choices' => ProductAttributes::where('status', 'published')->pluck('name', 'id')->all(),
//            'attr' => [
//                'class' => 'form-control select-search-full',
//                'multiple' => true,
//            ],
//            'value' => $product ? $product->custom_attributes()->pluck('id')->all() : [],
//        ]);


        $product = $this->getModel();

        // $values = [];
        // if ($product) {
        //     foreach ($product->attributes as $attribute) {
        //         // Lấy value từ bảng product_attribute_values
        //         $value = $attribute->values()->where('attribute_id', $attribute->id)->first();
        //         $values[$attribute->id] = $value ? $value->value : '';
        //     }
        // }
        $values = [];
        if ($product) {
            // Lấy values từ product_specifications
            foreach ($product->specifications as $spec) { // Giả sử có relation specifications()
                $values[$spec->attribute_id] = $spec->value;
            }
        }
        $globalGroups = \Botble\ProductSpefication\Models\SpecificationGroups::where('status', 'published')->pluck('name', 'id')->toArray();



        $this->add('custom_specifications_block', \Botble\Base\Forms\Fields\HtmlField::class, [
            'html' => view('plugins/productmanager::partials.product-specifications-table', [
                // ✅ THAY ĐỔI: specification_attributes
                'specifications' => \Botble\ProductSpefication\Models\SpecificationAttributes::where('status', 'published')->get(),
                'globalGroups' => $globalGroups,
                'values' => $values,
            ])->render(),
        ]);



//        //Remove Ảnh
//        if ($product && $product->images->count()) {
//            $this->add('remove_images', \Botble\Base\Forms\Fields\HtmlField::class, [
//                'html' => '<div style="margin-bottom:10px;font-weight:bold;">Remove Images</div>' .
//                    collect($product->images)->map(function ($img) {
//                        return '
//                    <div style="display:inline-block; margin:10px; text-align:center;">
//                        <img src="' . asset($img->image_url) . '" style="max-width:120px; display:block; margin-bottom:5px;" />
//                        <div>
//                            <input type="checkbox" id="remove_img_' . $img->id . '" name="remove_images[]" value="' . $img->id . '">
//                            <label for="remove_img_' . $img->id . '" style="margin-left:5px;">Remove</label>
//                        </div>
//                    </div>
//                ';
//                    })->implode(''),
//            ]);
//        }


//      Ảnh nhiều (gallery)
        $this->add('images', MediaImagesField::class, [
            'label' => __('Product Images'),
            'attr' => [
                'multiple' => true,
            ],
            // 'value' => $product ? $product->images->pluck('image_url')->map(fn($url) => url($url))->all() : [],

//            'values' => $product ? $product->images->pluck('image_url')->all() : [],
            'values' => $product
                ? str_replace('storage/', '', $product->images->pluck('image_url')->all())
                : [],

        ]);


        $attributes = \Botble\ProductManager\Models\ProductAttributes::where('status', 'published')->get();


        //Product variant
        $this->addMetaBoxes([
            'product_variant' => [
                'title' => __('Product Variant'),
                'content' => view('plugins/productmanager::partials.product-variant-table', [
                    'product' => $this->getModel(),
                    'attributes' => $attributes,
                ])->render(),
            ]
        ]);

        //Product Option
        $optionTypes = [
            'N/A'=>__('Please select option'),
            'Text'=>['Field'=>'Field'],
            'Select'=>['Dropdown'=>'Dropdown','Checkbox'=>'Checkbox','Radio'=>'Radio'],
        ];

        $product = $this->getModel()->loadMissing(['options' => fn($q)=>$q->with('values')]);

        // ✅ LẤY GLOBAL OPTIONS
        $globalOptions = \Botble\ProductManager\Models\ProductOption::where('status', 'published')
            ->whereHas('values',function($query){
                $query->where('is_primary', 1);
            })
            ->orderBy('name')
            ->get()
            ->mapWithKeys(function ($option) {
                $defaultValue = $option->values()->where('is_primary', 1)->first();
                return [
//                    $option->id => $option->name . ' (' . ($defaultValue->value ?? 'No default') . ')'
                    $option->id => $option->name
                ];
            })
            ->toArray();

        $this->addMetaBoxes([
            'product_option_box' => [
                'title' => __('Product Option'),
                'content' => view('plugins/productmanager::partials.product-option-form', [
                    'optionTypes' => $optionTypes,
//                    'product' => $this->getModel(),
                    'product' => $product,
                    'globalOptions' => $globalOptions, // ✅ THÊM DÒNG NÀY
                ])->render(),
            ]
        ])

            // Trạng thái
            ->add('status', SelectField::class, StatusFieldOption::make())
            //SKU

//            ->add('sku', TextField::class, TextFieldOption::make()
//                ->label(__('SKU'))
//                ->required()
//                ->value(old('sku') ?:  $this->getModel()?->sku ?:  (new Products())->generateSku())
////                ->attributes(['readonly' => request()->isMethod('get') && request()->routeIs('products.create')])
//                ->attributes(['readonly' => true])
//            )

            ->add('sku_block', HtmlField::class, [
                'html' => view('plugins/productmanager::partials.product-sku-block', [
                    'sku' => old('sku') ?: $this->getModel()?->sku ?: (new \Botble\ProductManager\Models\Products())->generateSku(),
                ])->render(),
            ])

            // Số lượng tồn kho
            ->add('stock_quantity', NumberField::class, [
                'label' => __('Stock Quantity'),
                'attr' => [
                    'placeholder' => __('Enter stock quantity'),
                    'hidden' => $this->getModel() && $this->getModel()->variants()->count() > 0 ? true : false, // hidden nếu có biến thể
                ],
                'required' => true,
            ])

            // Ảnh đại diện (thumbnail)
            ->add('thumbnail', MediaImageField::class, [
                'label' => __('Thumbnail'),
                'required' => true,
                'value' => $product ? $product->thumbnail : null,
            ])

            // Thương hiệu
            ->add('brand_id', SelectField::class, [
                'label' => __('Brand'),
                'choices' => Brands::query()->pluck('name', 'id')->all(),
                'attr' => [
                    'class' => 'form-control select-search-full',
                ],
                'required' => true,
                'value' => $product ? $product->brand_id : null,
            ])

            // Nhóm thuộc tính (Attribute Set)
            // Danh mục (Category)
            ->add('category_id', SelectField::class, [
                'label' => __('Category'),
                'choices' => \Botble\CategoryProduct\Models\Categoryproduct::query()->pluck('name', 'id')->all(),
                'attr' => [
                    'class' => 'form-control select-search-full',
                ],
                'required' => true,
                'value' => $product ? $product->category_id : null,
            ])

            ->setBreakFieldPoint('status');

    }
}
