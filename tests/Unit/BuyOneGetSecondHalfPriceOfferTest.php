<?php

namespace Tests\Unit;

use App\Domain\Basket\BasketLine;
use App\Domain\Catalog\CatalogProvider;
use App\Domain\Catalog\Models\Product;
use App\Domain\Offers\BuyOneGetSecondHalfPriceOffer;
use Mockery;
use Tests\TestCase;

class BuyOneGetSecondHalfPriceOfferTest extends TestCase
{
    /** @test */
    public function it_applies_no_discount_for_single_item()
    {
        $offer = new BuyOneGetSecondHalfPriceOffer();
        $catalog = Mockery::mock(CatalogProvider::class);

        // Mock product
        $product = new Product(['code' => 'R01', 'price_cents' => 3295]);
        $line = new BasketLine($product, 1);

        $result = $offer->apply([$line], $catalog);

        $this->assertEquals(0, $result->discount_cents);
    }

    /** @test */
    public function it_applies_discount_for_two_items()
    {
        // 2 items: 2nd gets 50% off
        // 3295 / 2 = 1647.5 -> 1647 cents

        $offer = new BuyOneGetSecondHalfPriceOffer();
        $catalog = Mockery::mock(CatalogProvider::class);
        $product = new Product(['code' => 'R01', 'price_cents' => 3295]);

        $catalog->shouldReceive('findByCode')->with('R01')->andReturn($product);

        $line = new BasketLine($product, 2);

        $result = $offer->apply([$line], $catalog);

        $this->assertEquals(1647, $result->discount_cents);
    }

    /** @test */
    public function it_applies_discount_only_to_pairs()
    {
        // 3 items: only 1 pair, so 1 discount of 1647 cents

        $offer = new BuyOneGetSecondHalfPriceOffer();
        $catalog = Mockery::mock(CatalogProvider::class);
        $product = new Product(['code' => 'R01', 'price_cents' => 3295]);

        $catalog->shouldReceive('findByCode')->with('R01')->andReturn($product);

        $line = new BasketLine($product, 3);

        $result = $offer->apply([$line], $catalog);

        $this->assertEquals(1647, $result->discount_cents);
    }

    /** @test */
    public function it_applies_discount_to_multiple_pairs()
    {
        // 4 items: 2 pairs -> 2 discounts
        // 1647 * 2 = 3294 cents

        $offer = new BuyOneGetSecondHalfPriceOffer();
        $catalog = Mockery::mock(CatalogProvider::class);
        $product = new Product(['code' => 'R01', 'price_cents' => 3295]);

        $catalog->shouldReceive('findByCode')->with('R01')->andReturn($product);

        $line = new BasketLine($product, 4);

        $result = $offer->apply([$line], $catalog);

        $this->assertEquals(3294, $result->discount_cents);
    }

    /** @test */
    public function it_does_not_apply_to_other_products()
    {
        $offer = new BuyOneGetSecondHalfPriceOffer();
        $catalog = Mockery::mock(CatalogProvider::class);

        $product = new Product(['code' => 'G01', 'price_cents' => 2495]);
        $line = new BasketLine($product, 2);

        $result = $offer->apply([$line], $catalog);

        $this->assertEquals(0, $result->discount_cents);
    }
}
