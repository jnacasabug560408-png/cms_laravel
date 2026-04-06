<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductType extends Model
{
    use HasFactory;

    // IMPORTANT: Siguraduhin na ito ang eksaktong pangalan ng table sa PHPMyAdmin
    protected $table = 'product_types';

    protected $fillable = ['type_name'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
    
    // Relationship para sa Brands (dahil ang brand ay nakadepende sa type)
    public function brands()
    {
        return $this->hasMany(Brand::class, 'product_type_id');
    }
}