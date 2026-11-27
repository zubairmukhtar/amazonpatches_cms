<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VectorQuote extends Model
{
    protected $connection = 'web';

    protected $table = "vector_quotes";

    public function users()
    {

        return $this->hasOne('App\UserWeb', 'id', 'user_id');
    }
}
