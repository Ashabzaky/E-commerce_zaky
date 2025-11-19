<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        // This is a sample product array. In a real application, 
        // you would fetch this from your database
        $products = [
            [
                'id' => 'kd18-slim-reaper',
                'name' => 'KD18 "Slim Reaper"',
                'price' => 'IDR 1,999,000',
                'image' => '/images/products/sepatu_05.png',
                'category' => 'Basketball Shoes'
            ],
            [
                'id' => 'wmns-air-zoom',
                'name' => 'Nike Air Zoom Pegasus',
                'price' => 'IDR 1,729,000',
                'image' => '/images/products/women-shoe-1.jpg',
                'category' => "Women's Running Shoes"
            ],
            [
                'id' => 'wmns-metcon',
                'name' => 'Nike Metcon 8',
                'price' => 'IDR 1,829,000',
                'image' => '/images/products/women-shoe-2.jpg',
                'category' => "Women's Training Shoes"
            ]
        ];

        // Filter products based on search query
        $results = array_filter($products, function($product) use ($query) {
            return stripos($product['name'], $query) !== false ||
                   stripos($product['category'], $query) !== false;
        });

        if ($request->ajax()) {
            return response()->json(array_values($results));
        }

        // For non-AJAX requests, return a view with the results
        return view('search-results', ['products' => array_values($results), 'query' => $query]);
    }
}