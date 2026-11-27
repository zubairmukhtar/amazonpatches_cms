<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $connection = "web";

    protected $table = "teams";

    protected $fillable = [

        "is_featured",
        "status"

    ];

}
