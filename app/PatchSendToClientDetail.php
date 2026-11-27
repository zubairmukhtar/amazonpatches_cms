<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PatchSendToClientDetail extends Model
{
    protected $connection = "web";

    protected $table = "patches_send_to_detail";
}
