<?php

namespace Database\Seeders;

use App\Domain\Catalog\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'code' => 'R01',
                'name' => 'Red Widget',
                'price_cents' => 3295, // $32.95
            ],
            [
                'code' => 'G01',
                'name' => 'Green Widget',
                'price_cents' => 2495, // $24.95
            ],
            [
                'code' => 'B01',
                'name' => 'Blue Widget',
                'price_cents' => 795, // $7.95
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['code' => $product['code']],
                $product
            );
        }
    }
}
