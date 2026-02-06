<?php

namespace App\Domain\Offers;

use App\Domain\Basket\BasketLine;
use App\Domain\Catalog\CatalogProvider;

class BuyOneGetSecondHalfPriceOffer implements OfferInterface
{
    /**
     * The product code this offer applies to.
     */
    private const TARGET_PRODUCT_CODE = 'R01';

    /**
     * Apply the buy one get second half price offer.
     *
     * Logic: For every 2 items of R01, the second item gets 50% discount.
     * Example:
     *   - 1 R01 = No discount
     *   - 2 R01 = Second item 50% off
     *   - 3 R01 = Only second item discounted (third is full price)
     *   - 4 R01 = Second and fourth items discounted
     *
     * @param array<BasketLine> $cartLines
     * @param CatalogProvider $catalog
     * @return OfferResult
     */
    public function apply(array $cartLines, CatalogProvider $catalog): OfferResult
    {
        $targetQuantity = 0;

        // Find the target product in cart
        foreach ($cartLines as $line) {
            if ($line->getCode() === self::TARGET_PRODUCT_CODE) {
                $targetQuantity = $line->quantity;
                break;
            }
        }

        // No discount if less than 2 items
        if ($targetQuantity < 2) {
            return new OfferResult(
                code: 'BUY1_GET2_HALF_R01',
                description: 'Buy 1 get 2nd half price for R01',
                discount_cents: 0
            );
        }

        // Get the product to calculate discount
        $product = $catalog->findByCode(self::TARGET_PRODUCT_CODE);

        if ($product === null) {
            return new OfferResult(
                code: 'BUY1_GET2_HALF_R01',
                description: 'Buy 1 get 2nd half price for R01',
                discount_cents: 0
            );
        }

        // Calculate number of discounted items
        // For every 2 items, 1 gets 50% off
        $discountedItems = intdiv($targetQuantity, 2);

        // Discount is 50% of product price per discounted item
        $discountPerItem = intdiv($product->price_cents, 2);
        $totalDiscount = $discountedItems * $discountPerItem;

        return new OfferResult(
            code: 'BUY1_GET2_HALF_R01',
            description: 'Buy 1 get 2nd half price for R01',
            discount_cents: $totalDiscount
        );
    }
}
