<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * App\FAQCategory
 *
 * @property int $id
 * @property string $name
 * @property bool $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\FAQ[] $faqs
 * @property-read int|null $faqs_count
 * @method static \Illuminate\Database\Eloquent\Builder|FAQCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FAQCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FAQCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|FAQCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FAQCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FAQCategory whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FAQCategory whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FAQCategory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class FAQCategory extends Model
{
    protected $connection = 'web';

    protected $table = 'sm_faq_categories';

    protected $guarded = ['id','created_at','updated_at'];

     /**
     * gets the FAQ's
     */
    public function faqs()
    {
        return $this->hasMany('App\FAQ');
    }

}
