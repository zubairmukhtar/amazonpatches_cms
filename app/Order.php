<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $connection = "web";

    protected $table = "orders";

    public function orderItems()
    {

        return $this->hasMany('App\OrderItem', 'order_id', 'id');
    }

    public function customers()
    {

        return $this->hasOne('App\Customer', 'id', 'customer_id');
    }
}
