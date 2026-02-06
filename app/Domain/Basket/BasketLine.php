<?php

namespace App\Domain\Basket;

use App\Domain\Catalog\Models\Product;
use InvalidArgumentException;

class BasketLine
{
    /**
     * Create a new basket line.
     *
     * @param Product $product
     * @param int $quantity
     */
    public function __construct(
        public readonly Product $product,
        public int $quantity
    ) {
        if ($quantity < 0) {
            throw new InvalidArgumentException('Quantity cannot be negative');
        }
    }

    /**
     * Get the subtotal for this line in cents (before discounts).
     *
     * @return int
     */
    public function getSubtotal(): int
    {
        return $this->product->price_cents * $this->quantity;
    }

    /**
     * Get the product code.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->product->code;
    }

    /**
     * Convert to array for API response.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'code' => $this->product->code,
            'name' => $this->product->name,
            'quantity' => $this->quantity,
            'price_cents' => $this->product->price_cents,
            'subtotal_cents' => $this->getSubtotal(),
            'formatted_price' => $this->product->formatPrice(),
            'formatted_subtotal' => $this->formatSubtotal(),
        ];
    }

    /**
     * Format the subtotal as currency.
     *
     * @return string
     */
    public function formatSubtotal(): string
    {
        return '$' . number_format($this->getSubtotal() / 100, 2);
    }
}
