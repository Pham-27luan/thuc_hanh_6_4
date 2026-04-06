<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Support\Mssv;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock_quantity',
        'image_path',
        'status',
        'discount_percent',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'discount_percent' => 'integer',
            'status' => ProductStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product): void {
            $product->discount_percent = max(0, min(100, (int) ($product->discount_percent ?? 0)));
            $product->stock_quantity = max(0, (int) ($product->stock_quantity ?? 0));

            if ($product->stock_quantity === 0) {
                $product->status = ProductStatus::OutOfStock;
            }
        });
    }

    public function getTable(): string
    {
        return Mssv::table('products');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    protected function discountedPrice(): Attribute
    {
        return Attribute::make(
            get: fn (): float => round(
                (float) $this->price * ((100 - (int) $this->discount_percent) / 100),
                2
            ),
        );
    }
}
