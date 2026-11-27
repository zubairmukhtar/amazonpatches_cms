<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Vector extends Model
{
    protected $connection = 'web';

    protected $fillable = ['id', 'vector_name','order_price', 'height', 'width', 'urgent', 'image', 'order_placement', 'required_format', 'order_fabric', 'instruction', 'user_id'];

    protected $table = "vector_orders";

    public function users()
    {

        return $this->hasOne('App\UserWeb', 'id', 'user_id');
    }

    public function vectorOrderRevision()
    {

        return $this->hasMany('App\VectorOrderRevision', 'vector_order_id', 'id');
    }
}
