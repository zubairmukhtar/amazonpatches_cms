<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Inbox extends Model
{
      
  protected $table ="inboxes";
  
  // protected $casts = ['file' => 'array'];


  public function from_user()
  {
    return $this->hasOne('App\User', "id", "from_user");
  }
  // protected $fillable = [
  //   'file', 'text', 'from_user', "to_user"
  // ];
}
