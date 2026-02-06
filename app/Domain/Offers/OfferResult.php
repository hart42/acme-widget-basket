<?php

namespace App\Domain\Offers;

class OfferResult
{
    /**
     * Create a new offer result.
     *
     * @param string $code Unique identifier for this offer
     * @param string $description Human-readable description
     * @param int $discount_cents Discount amount in cents
     */
    public function __construct(
        public readonly string $code,
        public readonly string $description,
        public readonly int $discount_cents
    ) {
    }

    /**
     * Convert to array for API responses.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'description' => $this->description,
            'amount_cents' => $this->discount_cents,
            'amount' => $this->formatDiscount(),
        ];
    }

    /**
     * Format discount as currency string.
     *
     * @return string
     */
    private function formatDiscount(): string
    {
        return '$' . number_format($this->discount_cents / 100, 2);
    }
}
