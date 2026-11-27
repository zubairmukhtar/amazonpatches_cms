<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WebCustomer extends Model
{
    protected $connection = 'web';

    protected $table = "users";

    protected $fillable =['id','name','status'];
}
