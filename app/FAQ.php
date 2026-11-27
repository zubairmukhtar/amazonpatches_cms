<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * App\FAQ
 *
 * @property int $id
 * @property int $sm_faq_category_id
 * @property string $heading
 * @property string $text
 * @property bool $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\FAQCategory|null $category
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ query()
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ whereHeading($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ whereSmFaqCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class FAQ extends Model
{
    protected $connection = 'web';

    protected $table = 'sm_faq';

    protected $guarded = ['id','created_at','updated_at'];

    /**
     * Get the category
     */
    public function category()
    {
        return $this->hasOne('App\FAQCategory', 'id', 'sm_faq_category_id');
    }
}
