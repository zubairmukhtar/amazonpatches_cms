<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    use HasFactory;

    protected  $connection = "web";

    protected $table = "services";

    protected $fillable = [

        "icon",
        "name",
        'text',
        "is_featured",
        "status"

    ];
}
