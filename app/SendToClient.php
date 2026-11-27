<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SendToClient extends Model
{
  protected $connection = 'web';

  protected $casts = ['file' => 'array'];
  
  protected $table="client_files";
    

}
