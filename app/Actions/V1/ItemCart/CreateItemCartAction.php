<?php

namespace App\Actions\V1\ItemCart;

use App\Models\CartItem;
use App\Models\Cart;

class CreateItemCartAction
{
    public function execute(array $data, $userId): CartItem
    {
        $cart = Cart::firstOrCreate(
            ['user_id' => $userId]
        );

        $cartItem = CartItem::create([
            'cart_id' => $cart->id,
            'service_id' => $data['service_id'],
            'mode' => $data['mode'],
            'kilo' => $data['mode'] === 'kilo' ? $data['kilo'] : null,
            'price_per_kilo' => $data['mode'] === 'kilo' ? $data['price_per_kilo'] : null,
            'items' => $data['mode'] === 'items' ? json_encode($data['items']) : null,

        ]);

        return $cartItem;
    }
}
