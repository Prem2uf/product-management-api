<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateProductRequest;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    /**
     * Add a new product with brands
     */
    public function store(CreateProductRequest $request)
    {
        try {
            $validatedData = $request->validated();
            $user = Auth::user();

            DB::beginTransaction();

            // Create the product
            $product = Product::create([
                'name' => $validatedData['name'],
                'description' => $validatedData['description'],
                'seller_id' => $user->id,
            ]);

            // Create brands for the product
            foreach ($validatedData['brands'] as $brandData) {
                $imagePath = null;
                
                // Handle image upload if present
                if (isset($brandData['image']) && $brandData['image']) {
                    $imagePath = $brandData['image']->store('brand-images', 'public');
                }

                Brand::create([
                    'product_id' => $product->id,
                    'name' => $brandData['name'],
                    'detail' => $brandData['detail'],
                    'image' => $imagePath,
                    'price' => $brandData['price'],
                ]);
            }

            DB::commit();

            // Load the product with brands for response
            $product->load('brands');

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'data' => [
                    'product' => [
                        'id' => $product->id,
                        'name' => $product->name,
                        'description' => $product->description,
                        'seller_id' => $product->seller_id,
                        'total_price' => $product->total_price,
                        'brands' => $product->brands->map(function ($brand) {
                            return [
                                'id' => $brand->id,
                                'name' => $brand->name,
                                'detail' => $brand->detail,
                                'image' => $brand->image ? Storage::url($brand->image) : null,
                                'price' => $brand->price,
                            ];
                        }),
                        'created_at' => $product->created_at,
                    ]
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * List products for authenticated seller with pagination
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $perPage = $request->get('per_page', 10);
            $page = $request->get('page', 1);

            $products = Product::where('seller_id', $user->id)
                ->with('brands')
                ->paginate($perPage, ['*'], 'page', $page);

            $productsData = $products->getCollection()->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'total_price' => $product->total_price,
                    'brands_count' => $product->brands->count(),
                    'brands' => $product->brands->map(function ($brand) {
                        return [
                            'id' => $brand->id,
                            'name' => $brand->name,
                            'detail' => $brand->detail,
                            'image' => $brand->image ? Storage::url($brand->image) : null,
                            'price' => $brand->price,
                        ];
                    }),
                    'created_at' => $product->created_at,
                    'pdf_url' => route('products.pdf', $product->id),
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Products retrieved successfully',
                'data' => [
                    'products' => $productsData,
                    'pagination' => [
                        'current_page' => $products->currentPage(),
                        'per_page' => $products->perPage(),
                        'total' => $products->total(),
                        'last_page' => $products->lastPage(),
                        'from' => $products->firstItem(),
                        'to' => $products->lastItem(),
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a product
     */
    public function destroy($id)
    {
        try {
            $user = Auth::user();
            
            $product = Product::where('id', $id)
                ->where('seller_id', $user->id)
                ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found or you do not have permission to delete this product'
                ], 404);
            }

            // Delete associated brand images
            foreach ($product->brands as $brand) {
                if ($brand->image) {
                    Storage::disk('public')->delete($brand->image);
                }
            }

            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate PDF for a product
     */
    public function generatePDF($id)
    {
        try {
            $user = Auth::user();
            
            $product = Product::where('id', $id)
                ->where('seller_id', $user->id)
                ->with('brands')
                ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found or you do not have permission to view this product'
                ], 404);
            }

            $data = [
                'product' => $product,
                'brands' => $product->brands,
                'total_price' => $product->total_price,
            ];

            $pdf = Pdf::loadView('pdf.product', $data);
            
            return $pdf->download('product-' . $product->id . '.pdf');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}