<?php

namespace App\Models\Services;

use App\Models\Product;
use Illuminate\Support\Str;
use App\Helpers\Uuid;

class ProductService
{
    public function addProduct($request)
    {
        $product = new Product();
        $product->uuid = Uuid::getUuid();
        $product->product_name = $request->product_name;
        $product->product_description = $request->product_description;
        $product->status = $request->status;
        $product->save();
    }

    
}