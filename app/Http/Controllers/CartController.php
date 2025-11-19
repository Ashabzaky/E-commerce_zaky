<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Session::get('cart', []);
        if (!is_array($cartItems)) {
            $cartItems = [];
            Session::put('cart', $cartItems);
        }
        return view('cart', compact('cartItems'));
    }

    public function add(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required',
                'name' => 'required',
                'price' => 'required|numeric',
                'color' => 'required',
                'size' => 'required',
                'image' => 'required'
            ]);

            $productId = $request->product_id;
            $cartKey = $productId . '-' . $request->size . '-' . $request->color;

            $cart = Session::get('cart', []);
            if (!is_array($cart)) {
                $cart = [];
            }

            if (isset($cart[$cartKey])) {
                $cart[$cartKey]['quantity']++;
            } else {
                $cart[$cartKey] = [
                    'id' => $productId,
                    'name' => $request->name,
                    'price' => $request->price,
                    'color' => $request->color,
                    'size' => $request->size,
                    'image' => $request->image,
                    'quantity' => 1
                ];
            }

            Session::put('cart', $cart);
            Log::info('Product added to cart', ['cart_key' => $cartKey]);

            return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
        } catch (\Exception $e) {
            Log::error('Error adding to cart: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menambahkan produk ke keranjang.');
        }
    }

    public function update(Request $request)
    {
        try {
            $cart = Session::get('cart', []);
            
            foreach ($request->quantity as $productId => $quantity) {
                if (isset($cart[$productId])) {
                    if ($quantity > 0) {
                        $cart[$productId]['quantity'] = $quantity;
                    } else {
                        unset($cart[$productId]);
                    }
                }
            }

            Session::put('cart', $cart);
            Log::info('Cart updated', ['cart_items' => count($cart)]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Keranjang berhasil diupdate'
                ]);
            }

            return redirect()->back()->with('success', 'Keranjang berhasil diupdate!');
        } catch (\Exception $e) {
            Log::error('Error updating cart: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengupdate keranjang'
                ], 500);
            }

            return redirect()->back()->with('error', 'Gagal mengupdate keranjang');
        }
    }

    public function remove(Request $request, $productId)
    {
        try {
            $cart = Session::get('cart', []);
            
            if (!isset($cart[$productId])) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Produk tidak ditemukan'
                    ], 404);
                }
                return redirect()->back()->with('error', 'Produk tidak ditemukan');
            }

            unset($cart[$productId]);
            Session::put('cart', $cart);
            Log::info('Product removed from cart', ['product_id' => $productId]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Produk berhasil dihapus dari keranjang'
                ]);
            }

            return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang!');
        } catch (\Exception $e) {
            Log::error('Error removing from cart: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus produk dari keranjang'
                ], 500);
            }

            return redirect()->back()->with('error', 'Gagal menghapus produk dari keranjang');
        }
    }
}
