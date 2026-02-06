<?php

namespace App\Http\Controllers\Api;

use App\Domain\Basket\Basket;
use App\Domain\Catalog\CatalogProvider;
use App\Domain\Delivery\DeliveryCalculator;
use App\Domain\Offers\BuyOneGetSecondHalfPriceOffer;
use App\Http\Requests\CheckoutRequest;
use Illuminate\Http\JsonResponse;

class CheckoutController
{
    /**
     * Calculate cart total with discounts and shipping.
     *
     * @param CheckoutRequest $request
     * @param CatalogProvider $catalog
     * @param DeliveryCalculator $deliveryCalculator
     * @return JsonResponse
     */
    public function calculateTotal(
        CheckoutRequest $request,
        CatalogProvider $catalog,
        DeliveryCalculator $deliveryCalculator
    ): JsonResponse {
        // Create basket with offers
        $offers = [
            new BuyOneGetSecondHalfPriceOffer(),
        ];

        $basket = new Basket($catalog, $deliveryCalculator, $offers);

        // Add items to basket
        foreach ($request->validated('items') as $item) {
            $basket->set($item['code'], $item['quantity']);
        }

        // Calculate total
        $total = $basket->total();

        return response()->json($total);
    }
}
