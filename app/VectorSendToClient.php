<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VectorSendToClient extends Model
{
    protected $connection = 'web';

    protected $table = "vector_send_to_client";
}
