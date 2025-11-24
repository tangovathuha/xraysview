<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;

class Procedure extends Model implements HasMedia
{
    use InteractsWithMedia;

    public $timestamps = true;

        protected $fillable = [
        'name',
        'examination_id',
    ];

        public function examination()
    {
        return $this->belongsTo(Examination::class);
    }

    public function result()
    {
        return $this->hasOne(ProcedureResult::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('xray_images')->useDisk('public');
        $this->addMediaCollection('result_pdf')->singleFile()->useDisk('public');
    }
}
