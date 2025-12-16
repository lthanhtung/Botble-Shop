<?php

namespace Botble\ProductManager\Cart;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class Cart
{
    const SESSION_KEY = 'productmanager_cart';

    /**
     * Thêm sản phẩm vào giỏ
     */
    public static function add($id, $name, $price, $qty = 1, $options = [])
    {
        $cart = self::get();
        $rowId = md5($id . serialize($options));

        if (isset($cart[$rowId])) {
            $cart[$rowId]['qty'] += $qty;
        } else {
            $cart[$rowId] = [
                'rowId' => $rowId,
                'id' => $id,
                'name' => $name,
                'price' => (float)$price,
                'qty' => (int)$qty,
                'options' => $options,
            ];
        }

        Session::put(self::SESSION_KEY, $cart);

        return $cart[$rowId];
    }

    /**
     * Cập nhật số lượng
     */
    public static function update($rowId, $qty)
    {
        $cart = self::get();

        if (isset($cart[$rowId])) {
            if ($qty <= 0) {
                unset($cart[$rowId]);
            } else {
                $cart[$rowId]['qty'] = (int)$qty;
            }
            Session::put(self::SESSION_KEY, $cart);
        }
    }

    /**
     * Xóa item
     */
    public static function remove($rowId)
    {
        $cart = self::get();
        unset($cart[$rowId]);
        Session::put(self::SESSION_KEY, $cart);
    }

    /**
     * Xóa toàn bộ giỏ
     */
    public static function destroy()
    {
        Session::forget(self::SESSION_KEY);
    }

    /**
     * Lấy toàn bộ giỏ
     */
    public static function get()
    {
        return Session::get(self::SESSION_KEY, []);
    }

    /**
     * Đếm số sản phẩm
     */
    public static function count()
    {
        return collect(self::get())->sum('qty');
    }

    /**
     * Tổng tiền
     */
    public static function total()
    {
        return collect(self::get())->sum(fn($item) => $item['price'] * $item['qty']);
    }

    /**
     * Lấy danh sách item (Collection)
     */
    public static function content(): Collection
    {
        return collect(self::get());
    }

    /**
     * Kiểm tra rỗng
     */
    public static function isEmpty(): bool
    {
        return empty(self::get());
    }
}
