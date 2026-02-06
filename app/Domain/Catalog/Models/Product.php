<?php

namespace App\Domain\Catalog\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'code',
        'name',
        'price_cents',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price_cents' => 'integer',
    ];

    /**
     * Convert product to array format for API responses.
     *
     * @return array<string, mixed>
     */
    public function toResponseArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'price_cents' => $this->price_cents,
            'formatted_price' => $this->formatPrice(),
        ];
    }

    /**
     * Format price in cents to currency string.
     */
    public function formatPrice(): string
    {
        return '$' . number_format($this->price_cents / 100, 2);
    }
}
