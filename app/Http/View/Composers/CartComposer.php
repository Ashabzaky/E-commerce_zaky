<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Session;

class CartComposer
{
    public function compose(View $view)
    {
        $cart = Session::get('cart', []);
        $cartCount = 0;

        if (is_array($cart)) {
            foreach ($cart as $item) {
                $cartCount += $item['quantity'];
            }
        }

        $view->with('cartCount', $cartCount);
    }
}