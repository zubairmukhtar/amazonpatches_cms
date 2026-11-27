<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $connection = "web";

    protected $table = "products";

    protected $fillable = ['status','is_featured'];

    protected $casts = [
        'gallery' => 'array',
    ];

    public function webMenu()
    {

        return $this->belongsToMany('App\WebMenu', 'products_categories', 'product_id', 'product_category_id')->where('parent_id','!=', 0);
    }

    function productDetails()
    {

        return $this->hasOne('App\ProductDetail', 'product_id', 'id');
    }

    function productCategory()
    {

        return $this->hasMany('App\ProductCategory', 'product_id', 'id');
    }
}
