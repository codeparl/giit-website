<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\services\ProductService;
use App\custom\Traits\PostManagerActions;
use App\Models\Product as ProductPost;

class Product extends ModelManager
{
    use PostManagerActions;

    /**
     * Submit new or updated product.
     */
    public function runSubmit()
    {
        $request = request();
        $service = new ProductService;

        if ($request->has('id')) {
            $service->update($request, ProductPost::find($request->id));
            return response()->json(['message' => 'Product updated successfully'], 201);
        }

        $service->create($request);
        return response()->json(['message' => 'Product stored successfully'], 201);
    }

    /**
     * Show form to create a new product.
     */
    public function runCreate()
    {
        $view = view('dashboard.website.templates.create-product')->render();
        return response()->json(['view' => $view]);
    }

    /**
     * Show paginated list of all products.
     */
    public function runList()
    {
        $view = view('dashboard.website.templates.all-products', [
            'products' => ProductPost::orderByDesc('created_at')->get()
        ])->render();

        return response()->json(['view' => $view]);
    }

    /**
     * Delete a product.
     */
    public function runDelete()
    {
        (new ProductService)->delete(ProductPost::find(request()->id));
        return response()->json(['message' => 'Product deleted']);
    }

    /**
     * Edit an existing product.
     */
    public function runEdit()
    {
        $product = ProductPost::find(request()->id);
        $view = view('dashboard.website.templates.create-product', [
            'product' => $product
        ])->render();

        return response()->json(['view' => $view]);
    }
}
