<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DigitizingQuote extends Model
{
    protected $connection = 'web';

    protected $table = "digitizing_quotes";

    public function users()
    {

        return $this->hasOne('App\UserWeb', 'id', 'user_id');
    }
}
