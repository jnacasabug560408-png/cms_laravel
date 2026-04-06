<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['product_name', 'product_type_id', 'brand_id', 'description', 'picture'];

    public function type()
    {
        return $this->belongsTo(ProductType::class, 'product_type_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }
}