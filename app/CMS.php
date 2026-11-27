<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * App\CMS
 *
 * @property int $id
 * @property string|null $icon this column holds css classes or image names
 * @property string|null $heading
 * @property string|null $text
 * @property bool $type 1 = home, 2 = highlights
 * @property bool $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|CMS newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CMS newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CMS query()
 * @method static \Illuminate\Database\Eloquent\Builder|CMS whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CMS whereHeading($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CMS whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CMS whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CMS whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CMS whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CMS whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CMS whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CMS extends Model
{
    protected $connection = 'web';
    
    protected $table = 'cms';

    protected $guarded = ['id','created_at','updated_at'];


    public function weMenu()
    {
        return $this->hasOne('App\WebMenu', 'id','parent_id');
    }

}
