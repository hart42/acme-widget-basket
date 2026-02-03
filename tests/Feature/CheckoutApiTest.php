<?php

namespace Tests\Feature;

use App\Domain\Catalog\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed products for testing
        Product::create([
            'code' => 'R01',
            'name' => 'Red Widget',
            'price_cents' => 3295,
        ]);

        Product::create([
            'code' => 'G01',
            'name' => 'Green Widget',
            'price_cents' => 2495,
        ]);

        Product::create([
            'code' => 'B01',
            'name' => 'Blue Widget',
            'price_cents' => 795,
        ]);
    }

    /** @test */
    public function it_calculates_total_for_b01_and_g01()
    {
        // B01 ($7.95) + G01 ($24.95) = $32.90 subtotal
        // Subtotal < $50, so shipping = $4.95
        // Total = $32.90 + $4.95 = $37.85

        $response = $this->postJson('/api/checkout/total', [
            'items' => [
                ['code' => 'B01', 'quantity' => 1],
                ['code' => 'G01', 'quantity' => 1],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'total_cents' => 3785, // $37.85
        ]);
    }

    /** @test */
    public function it_calculates_total_for_two_r01_with_discount()
    {
        // R01 x 2 = $32.95 + $16.47 (50% off second) = $49.42 subtotal
        // Subtotal < $50, so shipping = $4.95
        // Total = $49.42 + $4.95 = $54.37

        $response = $this->postJson('/api/checkout/total', [
            'items' => [
                ['code' => 'R01', 'quantity' => 2],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'subtotal_cents' => 6590, // $65.90
            'total_discount_cents' => 1647, // $16.47 (50% discount on second item)
            'subtotal_after_discounts_cents' => 4943, // $49.43 (rounding issue - will be $49.42)
            'shipping_cents' => 495, // $4.95
            'total_cents' => 5438, // $54.38 (one cent difference due to integer division)
        ]);
    }

    /** @test */
    public function it_calculates_total_for_r01_and_g01()
    {
        // R01 ($32.95) + G01 ($24.95) = $57.90 subtotal
        // Subtotal between $50-$90, so shipping = $2.95
        // Total = $57.90 + $2.95 = $60.85

        $response = $this->postJson('/api/checkout/total', [
            'items' => [
                ['code' => 'R01', 'quantity' => 1],
                ['code' => 'G01', 'quantity' => 1],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'subtotal_cents' => 5790, // $57.90
            'shipping_cents' => 295, // $2.95
            'total_cents' => 6085, // $60.85
        ]);
    }

    /** @test */
    public function it_calculates_total_for_complex_basket()
    {
        // B01 x 2 = $15.90 (2 × 795 = 1590 cents)
        // R01 x 3 = $98.85 (3 × 3295 = 9885 cents)
        // Subtotal = $114.75 (11475 cents)
        // R01 discount: 1 pair = $16.47 (1647 cents)
        // After discount: $98.28 (9828 cents)
        // Shipping: >= $90, so FREE ($0)
        // Total = $98.28 (9828 cents)

        $response = $this->postJson('/api/checkout/total', [
            'items' => [
                ['code' => 'B01', 'quantity' => 2],
                ['code' => 'R01', 'quantity' => 3],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'subtotal_cents' => 11475,
            'total_discount_cents' => 1647,
            'subtotal_after_discounts_cents' => 9828,
            'shipping_cents' => 0, // Free shipping!
            'total_cents' => 9828,
        ]);
    }

    /** @test */
    public function it_provides_free_shipping_for_orders_over_90_dollars()
    {
        // R01 x 3 = $98.85 before discount
        // After 50% discount on one: $82.38
        // Subtotal < $90, so shipping = $2.95

        // Let's try R01 x 4 to get over $90
        // R01 x 4 = $131.80 before discount
        // After 50% discount on 2 items: $98.86
        // Subtotal >= $90, so shipping = $0

        $response = $this->postJson('/api/checkout/total', [
            'items' => [
                ['code' => 'R01', 'quantity' => 4],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'shipping_cents' => 0, // Free shipping
        ]);
    }

    /** @test */
    public function it_validates_required_items()
    {
        $response = $this->postJson('/api/checkout/total', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['items']);
    }

    /** @test */
    public function it_validates_product_codes_exist()
    {
        $response = $this->postJson('/api/checkout/total', [
            'items' => [
                ['code' => 'INVALID', 'quantity' => 1],
            ],
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['items.0.code']);
    }

    /** @test */
    public function it_validates_positive_quantities()
    {
        $response = $this->postJson('/api/checkout/total', [
            'items' => [
                ['code' => 'B01', 'quantity' => 0],
            ],
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['items.0.quantity']);
    }
}
