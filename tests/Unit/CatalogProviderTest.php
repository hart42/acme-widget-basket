<?php

namespace Tests\Unit;

use App\Domain\Catalog\CatalogProvider;
use App\Domain\Catalog\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogProviderTest extends TestCase
{
    use RefreshDatabase;

    private CatalogProvider $provider;

    protected function setUp(): void
    {
        parent::setUp();
        $this->provider = new CatalogProvider();

        // Seeding database for tests
        Product::create(['code' => 'R01', 'name' => 'Red Widget', 'price_cents' => 3295]);
        Product::create(['code' => 'G01', 'name' => 'Green Widget', 'price_cents' => 2495]);
    }

    /** @test */
    public function it_can_retrieve_all_products()
    {
        $products = $this->provider->getAll();
        $this->assertCount(2, $products);
    }

    /** @test */
    public function it_can_find_product_by_code()
    {
        $product = $this->provider->findByCode('R01');
        $this->assertNotNull($product);
        $this->assertEquals('Red Widget', $product->name);
    }

    /** @test */
    public function it_returns_null_for_invalid_code()
    {
        $product = $this->provider->findByCode('INVALID');
        $this->assertNull($product);
    }

    /** @test */
    public function it_checks_if_product_exists()
    {
        $this->assertTrue($this->provider->exists('G01'));
        $this->assertFalse($this->provider->exists('INVALID'));
    }
}
