<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'categories' => 'required|array',
            'categories.*' => 'required|integer|exists:categories,id',
        ]);

        // Dispatch the job to create product and attach categories
        \App\Jobs\CreateProductWithCategoryJob::dispatch(
            [
                'name' => $validated['name'],
                'price' => $validated['price'],
            ],
            $validated['categories']
        );

        return response()->json(['message' => 'Product creation job dispatched.'], 202);
    }
}
