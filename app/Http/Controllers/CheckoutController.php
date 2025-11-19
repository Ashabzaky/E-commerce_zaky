<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        // Store checkout attempt in session
        session(['checkout_started' => true]);
        
        // Get cart data from session
        $cart = session('cart', []);
        
        // Get authenticated user
        $user = Auth::user();
        
        // Calculate cart totals
        $subtotal = 0;
        foreach($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        // Add tax (10%)
        $tax = $subtotal * 0.1;
        
        // Shipping cost (can be dynamic based on location/weight)
        $shipping = 30000; // Rp 30.000 flat rate
        
        // Calculate total
        $total = $subtotal + $shipping + $tax;
        
        return view('checkout', compact('cart', 'user', 'subtotal', 'shipping', 'tax', 'total'));
    }

    public function process(Request $request)
    {
        try {
            // Log untuk debugging
            \Log::info('Checkout process started', ['user_id' => Auth::id()]);
            
            // Validate the request
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone' => 'required|string|max:20',
                'address' => 'required|string',
                'city' => 'required|string',
                'postal_code' => 'required|string|max:10',
                'payment_method' => 'required|in:bank_transfer,cod,ewallet',
            ]);

            // Get cart from session
            $cart = session('cart', []);
            
            if(empty($cart)) {
                \Log::warning('Checkout failed: Empty cart');
                return redirect()->route('cart')->with('error', 'Keranjang belanja Anda kosong');
            }

            // Calculate totals
            $subtotal = 0;
            foreach($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            
            $tax = $subtotal * 0.1; // 10% tax
            $shipping = 30000; // Rp 30.000
            $total = $subtotal + $shipping + $tax;

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_amount' => $total,
                'shipping_address' => $request->address,
                'shipping_city' => $request->city,
                'shipping_postal_code' => $request->postal_code,
                'phone' => $request->phone,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'tax' => $tax
            ]);

            \Log::info('Order created', ['order_id' => $order->id]);

            // Create order items
            foreach($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'name' => $item['name'],
                    'size' => $item['size'] ?? null,
                    'color' => $item['color'] ?? null,
                    'image' => $item['image'] ?? null
                ]);
            }

            \Log::info('Order items created', ['order_id' => $order->id, 'items_count' => count($cart)]);

            // Clear the cart and checkout session
            session()->forget(['cart', 'checkout_started']);

            // Redirect to orders page with success message
            return redirect()->route('orders')->with([
                'success' => 'Pesanan Anda berhasil diproses!',
                'order_id' => $order->id
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Checkout error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan Anda. Silakan coba lagi.')->withInput();
        }
    }

    public function success()
    {
        if (!session('success') || !session('order_id')) {
            return redirect()->route('home');
        }

        $order = Order::with('items')->find(session('order_id'));
        if (!$order) {
            return redirect()->route('home');
        }

        return view('order.success', compact('order'));
    }
}