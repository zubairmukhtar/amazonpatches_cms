<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetail extends Model
{
    use HasFactory;

    protected $connection = "web";

    protected $table = "product_details";

    protected $casts = [
        'gallery_image' => 'array',
    ];

    // function product()
    // {

    //     return $this->hasOne('App\Product', 'id', 'product_id');
    // }
}
