<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Patches extends Model
{
    protected $connection = 'web';

    protected $table = "patches_orders";

        protected $fillable = ['id',"order_price","status"];

    public function users()
    {

        return $this->hasOne('App\UserWeb', 'id', 'user_id');
    }

    public function patchesOrderRevision()
    {

        return $this->hasMany('App\PatchesOrderRevision', 'patches_order_id', 'id');
    }
}
