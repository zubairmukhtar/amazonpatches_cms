<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PactchesSendToClient extends Model
{
        protected $connection ="web";
        
        protected $table ="patches_send_to_client";
        
         public function patchSendToClientDetail()
    {
        
        return $this->hasMany(PatchSendToClientDetail::class, 'patches_send_to_client_id', 'id');
    }

        
}
