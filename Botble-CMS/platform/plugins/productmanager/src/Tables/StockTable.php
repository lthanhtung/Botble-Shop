<?php

namespace Botble\ProductManager\Tables;

use Botble\Base\Facades\Action;
use Botble\ProductManager\Models\Products;
use Botble\Table\Actions\ViewAction;
use Botble\Table\Columns\FormattedColumn;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class StockTable extends ProductBulkEditableTable
{
    public function setup(): void
    {
        parent::setup();

        $this->hasOperations = false;

        $this
            ->addColumns([
                FormattedColumn::make('stock_quantity')
                    ->title('Quantity')
                    ->renderUsing(function (FormattedColumn $column) {
                        $product = $column->getItem();

                        // Nếu là sản phẩm cha và có biến thể → hiển thị dấu '-'
                        if (method_exists($product, 'variants') && $product->variants()->count() > 0) {
                            return '-';
                        }

                        // Lấy số lượng tồn kho
                        $value = $product->stock_quantity ?? 0;

                        // Nếu là biến thể
                        if (!empty($product->parent_id)) {
                            $variant = DB::table('product_variants')
                                ->where('id', $product->id)
                                ->first(['stock_quantity']);
                            $value = $variant ? ($variant->stock_quantity ?? 0) : $value;
                        }

                        return '<input type="number" class="form-control stock-input" data-id="' . $product->id . '" data-url="' . route('stock.update_quantity') . '" value="' . $value . '">';
                    })
                    ->orderable(false),

                FormattedColumn::make('stock_status')
                    ->title('Stock Status')
                    ->renderUsing(function (FormattedColumn $column) {
                        $product = $column->getItem();
                        $status = $product->stock_status ?? 'in_stock';

                        $options = [
                            'in_stock' => 'In Stock',
                            'out_of_stock' => 'Out of Stock',
//                            'preorder' => 'Pre order',
                        ];

                        $html = '<select class="form-control stock-status-select" data-id="' . $product->id . '" data-url="' . route('stock.update_quantity') . '">';
                        foreach ($options as $value => $label) {
                            $selected = $status === $value ? 'selected' : '';
                            $html .= "<option value='{$value}' {$selected}>{$label}</option>";
                        }
                        $html .= '</select>';

                        return $html;
                    })
                    ->orderable(false),

                FormattedColumn::make('view_log')
                    ->title('Stock Log')
                    ->renderUsing(function (FormattedColumn $column) {
                        $product = $column->getItem();

                        return '<button class="btn btn-sm btn-info btn-view-stock-logs"
                        data-id="' . $product->id . '"
                        data-parent="' . ($product->parent_id ?? 0) . '"
                        data-url="' . route('stock.logs') . '">
                        View Log
                    </button>';
                    })
                    ->orderable(false),
            ]);

    }

    public function query()
    {
        $productsQuery = Products::query()
            ->select([
                'id',
                'name',
                'sku',
                'stock_quantity',
                'stock_status',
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

        return Products::query()
//            ->fromSub($unionQuery, 'combined')
            ->fromSub($unionQuery, 'products')
            ->select([
                'id',
                'name',
                'sku',
                'stock_quantity',
                'stock_status',
                'status',
                'thumbnail',
                'parent_id',
            ])
            ->orderByRaw('COALESCE(parent_id, id)')
            ->orderByRaw('parent_id IS NOT NULL')
            ->orderBy('id');
    }
}
