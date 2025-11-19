<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Method untuk menampilkan detail produk dari database
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // No need to decode - Model already casts JSON to array
        // Ensure arrays are not null
        if (!is_array($product->sizes)) {
            $product->sizes = [];
        }
        if (!is_array($product->colors)) {
            $product->colors = [];
        }

        return view('product-detail', compact('product'));
    }

    // Method untuk search produk dari database
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        $results = Product::where('is_active', true)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('description', 'like', '%' . $query . '%')
                  ->orWhere('category', 'like', '%' . $query . '%');
            })
            ->take(10)
            ->get();

        if ($request->ajax()) {
            return response()->json($results);
        }

        return view('search-results', [
            'products' => $results,
            'query' => $request->q
        ]);
    }
}
