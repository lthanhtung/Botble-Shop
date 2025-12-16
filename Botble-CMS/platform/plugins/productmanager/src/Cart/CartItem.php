<?php

namespace Botble\ProductManager\Cart;

class CartItem
{
    public string $rowId;
    public $id;
    public string $name;
    public float $price;
    public int $qty;
    public array $options;

    public function __construct($data)
    {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
    }

    public function subtotal(): float
    {
        return $this->price * $this->qty;
    }
}
