<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['code', 'name', 'slug', 'description', 'price', 'stock', 'min_stock', 'image', 'category_id', 'supplier', 'entry_date'])]
class Product extends Model
{
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function getStatusStockAttribute()
    {
        if ($this->stock <= 0) return 'Habis';
        if ($this->stock <= $this->min_stock) return 'Hampir Habis';
        return 'Aman';
    }
}
