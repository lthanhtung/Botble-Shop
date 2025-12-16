<?php

namespace Botble\ProductManager\Models;

use Botble\ACL\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    use HasFactory;

    protected $table = 'stock_logs';
    public $timestamps = false; // Không dùng created_at / updated_at mặc định

    protected $fillable = [
        'product_id',
        'variant_id',
        'quantity_before',
        'quantity_after',
        'stock_status_before',
        'stock_status_after',
        'changed_by',
        'reason',
        'changed_at',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    public function variant(){
        return $this->belongsTo(ProductVariants::class, 'variant_id');
    }

    public function changedBy(){
        return $this->belongsTo(User::class, 'changed_by');
    }
}
