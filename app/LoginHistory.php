<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * App\LoginHistory
 *
 * @property int $id
 * @property int $user_id
 * @property string $user_name
 * @property string $type
 * @property string $datetime
 * @property-read \App\User|null $users
 * @method static \Illuminate\Database\Eloquent\Builder|LoginHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LoginHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LoginHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder|LoginHistory whereDatetime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LoginHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LoginHistory whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LoginHistory whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LoginHistory whereUserName($value)
 * @mixin \Eloquent
 */
class LoginHistory extends Model
{

    protected $table = 'users_login_history';
    protected $guarded = ['id','created_at','updated_at'];
    public $timestamps = FALSE;

    /**
     * returns the user
     */
    public function users()
    {
        return $this->hasOne('App\User', 'id', 'user_id');
    }

}
