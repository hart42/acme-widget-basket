<?php

namespace App\Domain\Basket;

use App\Domain\Catalog\CatalogProvider;
use App\Domain\Delivery\DeliveryCalculator;
use App\Domain\Offers\OfferInterface;
use InvalidArgumentException;

class Basket
{
    /**
     * @var array<string, BasketLine>
     */
    private array $lines = [];

    /**
     * Create a new basket.
     *
     * @param CatalogProvider $catalog
     * @param DeliveryCalculator $deliveryCalculator
     * @param array<OfferInterface> $offers
     */
    public function __construct(
        private readonly CatalogProvider $catalog,
        private readonly DeliveryCalculator $deliveryCalculator,
        private readonly array $offers = []
    ) {
    }

    /**
     * Add a product to the basket.
     *
     * @param string $code
     * @param int $quantity
     * @return void
     * @throws InvalidArgumentException
     */
    public function add(string $code, int $quantity = 1): void
    {
        $product = $this->catalog->findByCode($code);

        if ($product === null) {
            throw new InvalidArgumentException("Product with code '{$code}' not found");
        }

        if (isset($this->lines[$code])) {
            $this->lines[$code]->quantity += $quantity;
        } else {
            $this->lines[$code] = new BasketLine($product, $quantity);
        }
    }

    /**
     * Set the quantity for a product (overwrite existing).
     *
     * @param string $code
     * @param int $quantity
     * @return void
     */
    public function set(string $code, int $quantity): void
    {
        if ($quantity === 0) {
            unset($this->lines[$code]);
            return;
        }

        $product = $this->catalog->findByCode($code);

        if ($product === null) {
            throw new InvalidArgumentException("Product with code '{$code}' not found");
        }

        $this->lines[$code] = new BasketLine($product, $quantity);
    }

    /**
     * Remove a product from the basket.
     *
     * @param string $code
     * @return void
     */
    public function remove(string $code): void
    {
        unset($this->lines[$code]);
    }

    /**
     * Clear all items from the basket.
     *
     * @return void
     */
    public function clear(): void
    {
        $this->lines = [];
    }

    /**
     * Get all basket lines.
     *
     * @return array<BasketLine>
     */
    public function getLines(): array
    {
        return array_values($this->lines);
    }

    /**
     * Get subtotal before discounts (in cents).
     *
     * @return int
     */
    public function getSubtotal(): int
    {
        $subtotal = 0;

        foreach ($this->lines as $line) {
            $subtotal += $line->getSubtotal();
        }

        return $subtotal;
    }

    /**
     * Calculate the final total with all discounts and shipping.
     *
     * @return array<string, mixed>
     */
    public function total(): array
    {
        $subtotalCents = $this->getSubtotal();
        $discountResults = [];
        $totalDiscountCents = 0;

        // Apply all offers
        foreach ($this->offers as $offer) {
            $result = $offer->apply($this->getLines(), $this->catalog);

            if ($result->discount_cents > 0) {
                $discountResults[] = $result->toArray();
                $totalDiscountCents += $result->discount_cents;
            }
        }

        // Calculate subtotal after discounts
        $subtotalAfterDiscounts = $subtotalCents - $totalDiscountCents;

        // Calculate shipping based on discounted subtotal
        $shippingCents = $this->deliveryCalculator->calculate($subtotalAfterDiscounts);

        // Final total
        $totalCents = $subtotalAfterDiscounts + $shippingCents;

        return [
            'subtotal_cents' => $subtotalCents,
            'discounts' => $discountResults,
            'total_discount_cents' => $totalDiscountCents,
            'subtotal_after_discounts_cents' => $subtotalAfterDiscounts,
            'shipping_cents' => $shippingCents,
            'total_cents' => $totalCents,
            'formatted' => [
                'subtotal' => $this->formatCents($subtotalCents),
                'discounts' => $discountResults,
                'total_discount' => $this->formatCents($totalDiscountCents),
                'shipping' => $this->formatCents($shippingCents),
                'total' => $this->formatCents($totalCents),
            ],
        ];
    }

    /**
     * Format cents as currency string.
     *
     * @param int $cents
     * @return string
     */
    private function formatCents(int $cents): string
    {
        return '$' . number_format($cents / 100, 2);
    }

    /**
     * Check if basket is empty.
     *
     * @return bool
     */
    public function isEmpty(): bool
    {
        return empty($this->lines);
    }

    /**
     * Get the number of items in the basket.
     *
     * @return int
     */
    public function count(): int
    {
        $count = 0;
        foreach ($this->lines as $line) {
            $count += $line->quantity;
        }
        return $count;
    }
}
