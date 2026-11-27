<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DigitizingQuoteInbox extends Model
{
    
    
    protected $table = "digitizing_quotes_inbox";

    public function users()
    {
        return $this->hasOne('App\UserWeb', 'id', 'user_id');
    }

    public function from_user()
    {
      return $this->hasOne('App\User', "id", "from_user");
    }

    public function digitizingQuoteInboxDetails()
    {
        return $this->hasMany('App\DigitizingQuoteInboxDetails', 'digitizing_quotes_inbox_id', 'id');
    }
}
