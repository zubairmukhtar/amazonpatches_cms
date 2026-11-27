<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * App\ClientFiles
 *
 * @property int $id
 * @property string $file_name
 * @property string $file
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Client[] $clients
 * @property-read int|null $clients_count
 * @method static \Illuminate\Database\Eloquent\Builder|ClientFiles newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ClientFiles newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ClientFiles query()
 * @method static \Illuminate\Database\Eloquent\Builder|ClientFiles whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClientFiles whereFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClientFiles whereFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClientFiles whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClientFiles whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ClientFiles extends Model
{
    protected $guarded = ['id','created_at','updated_at'];


    /**
     * gets the clients for the files
     */
    public function clients()
    {
        return $this->hasMany('App\Client');
    }
}
