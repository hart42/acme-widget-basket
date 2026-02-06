<?php

namespace App\Domain\Delivery;

class DeliveryCalculator
{
    /**
     * Calculate shipping cost based on subtotal.
     *
     * Rules:
     *   - Orders under $50 (5000 cents) → $4.95 (495 cents)
     *   - Orders under $90 (9000 cents) → $2.95 (295 cents)
     *   - Orders $90+ (9000+ cents) → Free shipping
     *
     * @param int $subtotalCents
     * @return int Shipping cost in cents
     */
    public function calculate(int $subtotalCents): int
    {
        $rules = config('delivery.rules', []);

        // Evaluate rules from top to bottom (highest threshold first)
        foreach ($rules as $rule) {
            if ($subtotalCents >= $rule['threshold']) {
                return $rule['cost'];
            }
        }

        // Fallback to highest cost if no rule matches
        return 495;
    }
}
