<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VectorInbox extends Model
{

  protected $table = "vector_inbox";

  public function from_user()
  {
    return $this->hasOne('App\User', "id", "from_user");
  }
  // protected $fillable = [
  //   'file', 'text', 'from_user', "to_user"
  // ];
}
