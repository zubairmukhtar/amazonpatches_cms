<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $connection = "web";

    protected $table = "mf_category";

    protected $fillable = ['id', 'name', 'status'];
}
