<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $connection = "web";

    protected $table = "order_items";

    public function products()
    {

        return $this->hasMany('App\Product', 'id', 'product_id');
    }

}
