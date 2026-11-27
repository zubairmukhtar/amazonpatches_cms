<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatchQuote extends Model
{
    use HasFactory;

    protected $connection = "web";

    protected $table = "patches_quotes";

    public function users()
    {

        return $this->hasOne('App\UserWeb', 'id', 'user_id');
    }
}
