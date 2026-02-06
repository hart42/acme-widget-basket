<?php

namespace App\Domain\Catalog;

use App\Domain\Catalog\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class CatalogProvider
{
    /**
     * Get all products from the catalog.
     *
     * @return Collection<Product>
     */
    public function getAll()
    {
        return Product::all();
    }

    /**
     * Find a product by its code.
     *
     * @param string $code
     * @return Product|null
     */
    public function findByCode(string $code): ?Product
    {
        return Product::where('code', $code)->first();
    }

    /**
     * Check if a product exists by code.
     *
     * @param string $code
     * @return bool
     */
    public function exists(string $code): bool
    {
        return Product::where('code', $code)->exists();
    }
}
