<?php

namespace Botble\ProductManager\Http\Controllers;

use Botble\Base\Facades\Assets;
use Botble\Base\Http\Actions\DeleteResourceAction;
use Botble\ProductManager\Http\Requests\StockRequest;
use Botble\ProductManager\Models\Products;
use Botble\Base\Http\Controllers\BaseController;
use Botble\ProductManager\Tables\StockTable;
use Botble\ProductManager\Forms\StockForm;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StockController extends BaseController
{
    public function __construct()
    {
        $this
            ->breadcrumb()
            ->add(trans('plugins/productmanager::stock.name'), route('stock.index'));
    }

    public function index(StockTable $table)
    {
        $this->pageTitle(trans('plugins/productmanager::stock.name'));
        Assets::addScriptsDirectly([
            'https://cdn.jsdelivr.net/npm/sweetalert2@11',
            'js/stock-table.js',
            'js/stock_logs.js',
        ]);

        return $table->renderTable();
    }

    public function updateQuantity(Request $request)
    {
        Log::info('Update Quantity Request:', $request->all()); // Debug log

        $request->validate([
            'id' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $existsInProducts = Products::where('id', $value)->exists();
                    $existsInVariants = DB::table('product_variants')->where('id', $value)->exists();
                    if (!$existsInProducts && !$existsInVariants) {
                        $fail('The selected id is invalid or does not exist in products or variants.');
                    }
                },
            ],
            'stock_quantity' => 'nullable|integer|min:0',
            'stock_status' => 'nullable|in:in_stock,out_of_stock,preorder',
        ]);

        $userId = Auth::id(); // Người thay đổi
        $now = Carbon::now();

        $product = Products::find($request->id);
        if (!$product) {
            $variant = DB::table('product_variants')->where('id', $request->id)->first();
            if (!$variant) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy sản phẩm hoặc biến thể'], 404);
            }

            $oldQuantity = $variant->stock_quantity;
            $oldStatus = $variant->stock_status;

            $updateData = [];
            if ($request->has('stock_quantity')) {
                $updateData['stock_quantity'] = $request->stock_quantity;
                $updateData['stock_status'] = $request->stock_quantity == 0
                    ? 'out_of_stock'
                    : ($request->stock_status ?? ($request->stock_quantity > 0 ? 'in_stock' : $variant->stock_status));
            } elseif ($request->has('stock_status')) {
                $updateData['stock_status'] = $request->stock_status;
            }

            DB::table('product_variants')->where('id', $request->id)->update($updateData);

            // Ghi log
            DB::table('stock_logs')->insert([
                'product_id' => $variant->product_id,
                'variant_id' => $variant->id,
                'quantity_before' => $oldQuantity,
                'quantity_after' => $updateData['stock_quantity'] ?? $oldQuantity,
                'stock_status_before' => $oldStatus,
                'stock_status_after' => $updateData['stock_status'] ?? $oldStatus,
                'changed_by' => $userId,
                'reason' => '',
                'changed_at' => $now,
            ]);

            // Đồng bộ stock_quantity và stock_status cho sản phẩm chính
            $productId = $variant->product_id;
            $product = Products::find($productId);
            if ($product) {
                $totalStock = DB::table('product_variants')
                    ->where('product_id', $productId)
                    ->sum('stock_quantity');
                $product->stock_quantity = $totalStock;
                $product->stock_status = $totalStock == 0
                    ? 'out_of_stock'
                    : ($product->stock_status ?? ($totalStock > 0 ? 'in_stock' : 'out_of_stock'));
                $product->save();
            }
        } else {
            $oldQuantity = $product->stock_quantity;
            $oldStatus = $product->stock_status;

            if ($request->has('stock_quantity')) {
                $product->stock_quantity = $request->stock_quantity;
                $product->stock_status = $request->stock_quantity == 0
                    ? 'out_of_stock'
                    : ($request->stock_status ?? ($request->stock_quantity > 0 ? 'in_stock' : $product->stock_status));
            } elseif ($request->has('stock_status')) {
                $product->stock_status = $request->stock_status;
            }
            $product->save();

            // Ghi log
            DB::table('stock_logs')->insert([
                'product_id' => $product->id,
                'variant_id' => null,
                'quantity_before' => $oldQuantity,
                'quantity_after' => $product->stock_quantity,
                'stock_status_before' => $oldStatus,
                'stock_status_after' => $product->stock_status,
                'changed_by' => $userId,
                'reason' => '',
                'changed_at' => $now,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => trans('core/base::notices.update_success_message')
        ]);
    }


    public function getStockLogs(Request $request)
    {
        $productId = $request->id;

        $logs = DB::table('stock_logs')
            ->leftJoin('users', 'stock_logs.changed_by', '=', 'users.id')
            ->leftJoin('products', 'stock_logs.product_id', '=', 'products.id')
            ->leftJoin('product_variants', 'stock_logs.variant_id', '=', 'product_variants.id')
            ->where(function ($query) use ($productId) {
                $query->where('stock_logs.product_id', $productId)
                    ->orWhere('stock_logs.variant_id', $productId);
            })
            ->select([
                'stock_logs.*',
                DB::raw("CONCAT(users.first_name, ' ', users.last_name) as changed_by_name"),
                'products.name as product_name',
                'product_variants.name as variant_name',
            ])
            ->orderByDesc('stock_logs.changed_at')
            ->get();

        // Trả về view blade
        return view('plugins/productmanager::stock.stock_log', compact('logs'));
    }

}
