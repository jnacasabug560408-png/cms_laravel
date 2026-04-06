<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table = 'brands'; 

    protected $fillable = ['product_type_id', 'brand_name'];

    public function type()
    {
        return $this->belongsTo(ProductType::class, 'product_type_id');
    }
}