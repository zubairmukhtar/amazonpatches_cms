<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FreeDownload extends Model
{
    protected $connection = 'web';

    protected $table = "free_dowloads";

    public function freeDownloadFiles()
    {
        return $this->hasMany('App\FreeDownloadFiles', 'free_download_id', 'id');
    }

    protected static function booted()
    {
        static::deleting(function ($record) {

            //can also use higher order magic
            //$record->freeDownloadFiles->each->delete();

            foreach ($record->freeDownloadFiles as $file) {
                $file->delete();
            }
        });
    }
}
