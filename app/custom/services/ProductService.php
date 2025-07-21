<?php

namespace App\custom\services;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ProductService
{
    /**
     * Store a new product.
     */
    public function create(Request $request): Product
    {
        $data = $this->validate($request);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $data['image'] = storeImage($request, 'image', true, 'assets/images/products');
        }

        return Product::create($data);
    }

    /**
     * Update an existing product.
     */
    public function update(Request $request, Product $product): Product
    {
        $data = $this->validate($request, $product->id);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            if ($product->image && File::exists(storage_path('app/public/' . $product->image))) {
                File::delete(storage_path('app/public/' . $product->image));
            }

            $data['image'] = storeImage($request, 'image', true, 'assets/images/products');
        }

        $product->update($data);
        return $product;
    }

    /**
     * Delete a product and its image.
     */
    public function delete(Product $product): bool
    {
        if ($product->image && File::exists(storage_path('app/public/' . $product->image))) {
            File::delete(storage_path('app/public/' . $product->image));
        }

        return $product->delete();
    }

    /**
     * Validate product input.
     */
    protected function validate(Request $request, $productId = null): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'student_name' => 'nullable|string|max:100',
            'course' => 'nullable|string|max:100',
            'price' => 'nullable|numeric|min:0',
            'is_featured' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }
}
