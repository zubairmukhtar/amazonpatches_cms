<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PactchesQuoteSendToClient extends Model
{
    use HasFactory;

    protected $connection ="web";

    protected $table ="patches_quote_send_to_client";


}
