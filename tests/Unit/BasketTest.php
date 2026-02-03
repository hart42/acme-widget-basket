<?php

namespace Tests\Unit;

use App\Domain\Basket\Basket;
use App\Domain\Catalog\CatalogProvider;
use App\Domain\Catalog\Models\Product;
use App\Domain\Delivery\DeliveryCalculator;
use App\Domain\Offers\OfferResult;
use Mockery;
use Tests\TestCase;

class BasketTest extends TestCase
{
    /** @test */
    public function it_calculates_basket_total_without_offers()
    {
        $catalog = Mockery::mock(CatalogProvider::class);
        $delivery = Mockery::mock(DeliveryCalculator::class);

        $product = new Product(['code' => 'P01', 'name' => 'Test Product', 'price_cents' => 1000]);
        $catalog->shouldReceive('findByCode')->with('P01')->andReturn($product);

        // Mock shipping to return 500 cents
        $delivery->shouldReceive('calculate')->with(2000)->andReturn(500);

        $basket = new Basket($catalog, $delivery, []);
        $basket->add('P01', 2);

        $total = $basket->total();

        $this->assertEquals(2000, $total['subtotal_cents']); // 2 * 1000
        $this->assertEquals(0, $total['total_discount_cents']);
        $this->assertEquals(500, $total['shipping_cents']);
        $this->assertEquals(2500, $total['total_cents']); // 2000 + 500
    }

    /** @test */
    public function it_applies_offers_correctly()
    {
        $catalog = Mockery::mock(CatalogProvider::class);
        $delivery = Mockery::mock(DeliveryCalculator::class);
        $offer = Mockery::mock(\App\Domain\Offers\OfferInterface::class);

        $product = new Product(['code' => 'P01', 'name' => 'Test', 'price_cents' => 1000]);
        $catalog->shouldReceive('findByCode')->with('P01')->andReturn($product);

        // Mock offer to return 500 cents discount
        $offerResult = new OfferResult('TEST', 'Test Offer', 500);
        $offer->shouldReceive('apply')->andReturn($offerResult);

        // Subtotal = 2000, Discount = 500, After Discount = 1500
        $delivery->shouldReceive('calculate')->with(1500)->andReturn(500);

        $basket = new Basket($catalog, $delivery, [$offer]);
        $basket->add('P01', 2);

        $total = $basket->total();

        $this->assertEquals(2000, $total['subtotal_cents']);
        $this->assertEquals(500, $total['total_discount_cents']);
        $this->assertEquals(1500, $total['subtotal_after_discounts_cents']);
        $this->assertEquals(500, $total['shipping_cents']);
        $this->assertEquals(2000, $total['total_cents']); // 1500 + 500
    }

    /** @test */
    public function it_can_add_and_remove_items()
    {
        $catalog = Mockery::mock(CatalogProvider::class);
        $delivery = Mockery::mock(DeliveryCalculator::class);

        $product = new Product(['code' => 'P01', 'name' => 'Test', 'price_cents' => 1000]);
        $catalog->shouldReceive('findByCode')->with('P01')->andReturn($product);

        $basket = new Basket($catalog, $delivery);

        $basket->add('P01', 1);
        $this->assertCount(1, $basket->getLines());
        $this->assertEquals(1, $basket->count());

        $basket->add('P01', 2); // Add 2 more
        $this->assertEquals(3, $basket->count());

        $basket->set('P01', 5); // Set to 5
        $this->assertEquals(5, $basket->count());

        $basket->remove('P01');
        $this->assertCount(0, $basket->getLines());
        $this->assertTrue($basket->isEmpty());
    }
}
