<?php

namespace App\Models;

use App\Support\Mssv;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
        ];
    }

    public function getTable(): string
    {
        return Mssv::table('categories');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
