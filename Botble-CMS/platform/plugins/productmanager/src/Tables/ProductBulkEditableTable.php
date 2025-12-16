<?php

namespace Botble\ProductManager\Tables;

use Botble\Media\Facades\RvMedia;
use Botble\ProductManager\Models\Products;
use Botble\Table\Abstracts\TableAbstract;
use Botble\Table\Columns\Column;
use Botble\Table\Columns\FormattedColumn;
use Botble\Table\Columns\IdColumn;
use Botble\Table\Columns\ImageColumn;
use Illuminate\Support\Arr;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

abstract class ProductBulkEditableTable extends TableAbstract
{
    protected int $pageLength = 100;
    protected bool $hasResponsive = false;

    public function hasColumnVisibilityEnabled(): bool
    {
        return false;
    }

    public function setup(): void
    {
        $this
            ->addColumns([
//                IdColumn::make()->orderable(false),
                FormattedColumn::make('id')
                    ->title('ID')
                    ->renderUsing(function (FormattedColumn $column) {
                        $item = $column->getItem();

                        // Nếu có parent_id => đây là variant, ẩn ID
                        return $item->parent_id ? '' : $item->id;
                    })
                    ->orderable(false),

//                ImageColumn::make()->orderable(false), cai này không xuất ra được hình ảnh
                FormattedColumn::make('thumbnail')
                    ->title('Image')
                    ->renderUsing(function (FormattedColumn $column) {
                        $item = $column->getItem();
                        $imageUrl = RvMedia::getImageUrl($item->thumbnail, 'thumb', false, RvMedia::getDefaultImage());
                        return '<img src="' . e($imageUrl) . '" alt="" width="70">';
                    })
                    ->orderable(false),


//                FormattedColumn::make('thumbnail')
//                    ->title('Image')
//                    ->renderUsing(function (FormattedColumn $column) {
//                        $item = $column->getItem();
//
//                        // Nếu là variant => không hiển thị hình
//                        if ($item->parent_id) {
//                            return ''; // để trống
//                        }
//
//                        // Ngược lại, hiển thị hình
//                        $url = $item->thumbnail ? asset('storage/'. $item->thumbnail) : null;
//
//                        return $url
//                            ? '<img src="' . e($url) . '" alt="' . e($item->name) . '" width="100" height="auto">'
//                            : '';
//                    })
//                    ->orderable(false),


                FormattedColumn::make('name')
                    ->title('Product Name')
                    ->renderUsing(function (FormattedColumn $column) {
                        $item = $column->getItem();
                        $name = e($item->name);
                        $sku = e($item->sku ?? 'N/A');

                        // Sản phẩm cha (không có parent_id)
                        if (!$item->parent_id) {
                            $editUrl = route('products.edit', $item->id);

                            return '
                                    <div class="d-block">
                                        <div class="mb-1">
                                            <a href="' . $editUrl . '" class="fw-bold text-primary">
                                                ' . $name . '
                                            </a>
                                        </div>
                                        <div class="d-block text-muted">
                                            SKU: ' . $sku . '
                                        </div>
                                    </div>
                                ';
                        }

                        // Biến thể (variant)
                        return '
                                <div class="d-flex align-items-start justify-content-start">
                                    <div class="me-1 text-muted">↳</div>
                                    <div>
                                        <div class="d-block text-success mb-1 fw-semibold">
                                            ' . $name . '
                                        </div>
                                        <div class="d-block text-muted">
                                            SKU: ' . $sku . '
                                        </div>
                                    </div>
                                </div>
                            ';
                    })
                    ->orderable(false),


            ]);

    }

//    // ← FIX: CHỈ 1 DÒNG!(Chưa có tìm kiếm)
//    public function ajax(): JsonResponse
//    {
//        return parent::ajax();
//    }

    public function ajax(): JsonResponse
    {
        $data = $this->table
            ->eloquent($this->query())
            ->filter(function ($query) {
                $keyword = request()->input('search.value');
                if ($keyword) {
                    // Lấy danh sách ID của các biến thể khớp với từ khóa
                    $variantIds = DB::table('product_variants')
                        ->where('name', 'LIKE', '%' . $keyword . '%')
                        ->pluck('product_id')
                        ->toArray();

                    // Tìm kiếm trên cột name và bao gồm sản phẩm gốc của các biến thể khớp
                    $query->where(function ($q) use ($keyword, $variantIds) {
                        $q->where('name', 'LIKE', '%' . $keyword . '%')
                            ->orWhereIn('id', $variantIds);
                    });
                }
                return $query;
            });

        return $this->toJson($data);
    }


//    public function query()
//    {
//        return Products::query()->select([
//            'id', 'name', 'sku', 'stock_quantity', 'status', 'thumbnail'
//        ]);
//    }

    public function query()
    {
        $productsQuery = Products::query()
            ->select([
                'id',
                'name',
                'sku',
                'stock_status',
                'stock_quantity',
                'status',
                'thumbnail',
                DB::raw('NULL as parent_id'),
            ]);

        $variantsQuery = DB::table('product_variants')
            ->select([
                'id',
                'name',
                'sku',
                'stock_quantity',
                'stock_status',
                'status',
                'thumbnail',
                'product_id as parent_id',
            ]);

        $unionQuery = $productsQuery->unionAll($variantsQuery);

//        return Products::query()
//            ->fromSub($unionQuery, 'combined')
//            ->select('*')
//            ->orderByRaw('COALESCE(parent_id, id)')
//            ->orderByRaw('parent_id IS NOT NULL')
//            ->orderBy('id');
        return Products::query()
            ->fromSub($unionQuery, 'products')
            ->select('*')
            ->orderByRaw('COALESCE(parent_id, id)')
            ->orderByRaw('parent_id IS NOT NULL')
            ->orderBy('id');
    }

}
