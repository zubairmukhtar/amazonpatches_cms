<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurClient extends Model
{
    use HasFactory;

    protected $connection = "web";

    protected $table = "clients";

    protected $fillable = ['id', 'icon', 'is_featured', 'status'];
}
