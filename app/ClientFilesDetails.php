<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ClientFilesDetails extends Model
{
    protected $connection = 'web';

    protected $table = "client_files_details";
}
