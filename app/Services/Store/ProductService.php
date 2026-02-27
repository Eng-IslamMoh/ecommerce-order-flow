<?php

namespace App\Services\Store;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    public function list(): Collection
    {
        return Product::query()->orderBy('created_at', 'desc')->get();
    }

    public function findOrFail(int $productId): Product
    {
        return Product::query()->findOrFail($productId);
    }
}
