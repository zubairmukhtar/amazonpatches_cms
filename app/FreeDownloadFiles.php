<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FreeDownloadFiles extends Model
{
    protected $connection = 'web';

    protected $table = "free_dowload_files";


    protected static function booted()
    {
        static::deleting(function ($record) {

            /**
             * if images field contains string with comma separated paths to image files
             * convert to array explode(',', $record->images)
             * replace comma with whatever separator is used eg ;
             */
            foreach (explode(',', $record->files) as $image) {
                Storage::delete($image);
            }
        });
    }
}
