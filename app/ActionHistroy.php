<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * App\ActionHistroy
 *
 * @property int $id
 * @property int $user_id
 * @property int $menu_id
 * @property int $permission_id
 * @property int $website_id
 * @property string|null $user_name
 * @property string|null $menu_name
 * @property string|null $permission_name
 * @property string $website_name
 * @property string $datetime
 * @property-read \App\Menu|null $menu
 * @property-read \App\Permission|null $permission
 * @property-read \App\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy query()
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy whereDatetime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy whereMenuId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy whereMenuName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy wherePermissionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy wherePermissionName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy whereUserName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy whereWebsiteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActionHistroy whereWebsiteName($value)
 * @mixin \Eloquent
 */
class ActionHistroy extends Model
{
    protected $table = 'action_history';

    public $timestamps = false;

    
    /**
     * returns the user
     */
    public function user()
    {
        return $this->hasOne('App\User', 'id', 'user_id');
    }

    
    /**
     * returns the menu
     */
    public function menu()
    {
        return $this->hasOne('App\Menu', 'id', 'menu_id');
    }

    
    /**
     * returns the permission
     */
    public function permission()
    {
        return $this->hasOne('App\Permission', 'id', 'permission_id');
    }
    
}
