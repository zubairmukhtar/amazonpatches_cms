<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Digitizing extends Model
{

    protected $connection = 'web';

    protected $fillable = ['id', 'order_name', 'order_price', 'height', 'width', 'urgent', 'image', 'order_placement', 'required_format', 'order_fabric', 'instruction', 'user_id'];


    protected $table = "digitizing_orders";

        

    public function users()
    {

        return $this->hasOne('App\UserWeb', 'id', 'user_id');
    }

    public function digitizingOrderRivising()
    {

        return $this->hasMany('App\DigitizingOrderRevision', 'digitizing_order_id', 'id');
    }
}
