<?php

namespace Tests\Unit;

use App\Domain\Delivery\DeliveryCalculator;
use Tests\TestCase;

class DeliveryCalculatorTest extends TestCase
{
    private DeliveryCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new DeliveryCalculator();
    }

    /** @test */
    public function it_calculates_shipping_for_orders_under_50_dollars()
    {
        // 49.99 * 100 = 4999 cents
        $cost = $this->calculator->calculate(4999);
        $this->assertEquals(495, $cost); // $4.95
    }

    /** @test */
    public function it_calculates_shipping_for_orders_exactly_50_dollars()
    {
        $cost = $this->calculator->calculate(5000);
        $this->assertEquals(295, $cost); // $2.95
    }

    /** @test */
    public function it_calculates_shipping_for_orders_between_50_and_90_dollars()
    {
        // 75.00 * 100 = 7500 cents
        $cost = $this->calculator->calculate(7500);
        $this->assertEquals(295, $cost); // $2.95
    }

    /** @test */
    public function it_calculates_shipping_for_orders_exactly_90_dollars()
    {
        $cost = $this->calculator->calculate(9000);
        $this->assertEquals(0, $cost); // Free
    }

    /** @test */
    public function it_calculates_shipping_for_orders_over_90_dollars()
    {
        $cost = $this->calculator->calculate(12000); // $120.00
        $this->assertEquals(0, $cost); // Free
    }
}
