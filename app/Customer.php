<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $connection = "web";

    protected $table ="customers";

 

    public function order()
    {

        return $this->belongsTo('App\Order', 'id', 'customer_id');
    }

}
