<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PatchesInbox extends Model
{

  protected $table = "patches_inbox";



  public function from_user()
  {
    return $this->hasOne('App\User', "id", "from_user");
  }
}
