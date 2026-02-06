<?php

namespace App\Http\Controllers\Api;

use App\Domain\Catalog\CatalogProvider;
use Illuminate\Http\JsonResponse;

class ProductController
{
    /**
     * Get all products from the catalog.
     *
     * @param CatalogProvider $catalog
     * @return JsonResponse
     */
    public function index(CatalogProvider $catalog): JsonResponse
    {
        $products = $catalog->getAll();

        $response = $products->map(fn($product) => $product->toResponseArray());

        return response()->json($response);
    }
}
