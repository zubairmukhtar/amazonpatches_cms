<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * App\WebMenu
 *
 * @property int $id
 * @property int $parent_id
 * @property string|null $icon
 * @property string $name
 * @property string|null $route menus that will host children will have a route of null
 * @property bool $is_seo
 * @property bool $is_content
 * @property string|null $content_route
 * @property string|null $seo_tags
 * @property string|null $seo_description
 * @property int $sort
 * @property bool $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|WebMenu[] $children
 * @property-read int|null $children_count
 * @property-read WebMenu|null $father
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu query()
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereContentRoute($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereIsContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereIsSeo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereRoute($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereSeoDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereSeoTags($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WebMenu whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class WebMenu extends Model
{
    protected $connection = 'web';
    
    protected $table = 'web_menus';

    protected $guarded = ['id','created_at','updated_at'];


    public function product()
    {
        return $this->belongsToMany('App\Product', 'products_categories', 'product_category_id', 'product_id');
    }

    /**
     * Has many children
     */
    public function children()
    {
        return $this->hasMany('App\WebMenu', 'parent_id', 'id');
    }

    /**
     * Has one father
     */
    public function father()
    {
        return $this->hasOne('App\WebMenu', 'id','parent_id');
    }
}
