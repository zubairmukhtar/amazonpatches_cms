<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VectorQuoteSendToClient extends Model
{
    use HasFactory;

    protected $connection = "web";
    protected $table = "vector_quote_send_to_client";
}
