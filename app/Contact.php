<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $connection = 'web';

    protected $table = "contacts";

    protected $fillable = ['id', 'name', 'company_name', 'phone', 'email', 'message'];
}
