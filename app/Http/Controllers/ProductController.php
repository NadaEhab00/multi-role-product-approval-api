<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponseTrait; 

    // Vendor adds product
    public function store(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name' => 'required|string',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $product = Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'vendor_id' => auth()->id(),
        
        ]);

        return $this->createdResponse(
            $product,
            'Product created successfully, waiting for admin approval'
        );
    }

    // Admin approves/rejects
    public function approve(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'status' => 'required|in:approved,rejected',
            'product_id' => 'required|exists:pgsql_products.products,id',          
        ]);


        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }
        
        $product = Product::find($request->product_id);

        if (!$product) { 
            return $this->notFoundResponse('Product not found');
        }

        $product->update(['status' => $request->status]);

        return $this->successResponse(
            $product,
            "Product status updated to {$request->status}"
        );
    }

    // Users see only approved products
    public function index()
    {
        $products = Product::where('status', 'approved')->get();

        return $this->successResponse(
            $products,
            'Products retrieved successfully'
        );
    }


}