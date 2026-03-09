<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Market;

class SearchController extends Controller
{
    public function search(Request $request)
{
    try {
        $name = $request->name;

       
        $markets = Market::where('name', 'like', '%' . $name . '%')->with('image')->get();

    
        $products = Product::where('name', 'like', '%' . $name . '%')->with(['image', 'markets:id'])
            ->get();
            $products->each(function ($product) {
                $firstMarket = $product->markets->first(); 
                $product->market_id = $firstMarket ? $firstMarket->id : null;
                 $product->unsetRelation('markets');
            });
   
        if ($markets->isEmpty() && $products->isEmpty()) {
            return response()->json([
                'status' => 404,
                'message' => 'No results found for the provided name.',
            ],404);
        }

       
        return response()->json([
            'status' => 200,
            'message' => 'Results retrieved successfully.',
            'data' => [
                'markets' => $markets,
                'products' => $products,
            ],
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 500,
            'message' => 'An error occurred during the search process.',
            'error' => $e->getMessage(),
        ]);
    }
}
}
