<?php

namespace App\Domain\Offers;

use App\Domain\Catalog\CatalogProvider;

interface OfferInterface
{
    /**
     * Apply offer to basket lines and return discount result.
     *
     * @param array<\App\Domain\Basket\BasketLine> $cartLines
     * @param CatalogProvider $catalog
     * @return OfferResult
     */
    public function apply(array $cartLines, CatalogProvider $catalog): OfferResult;
}
