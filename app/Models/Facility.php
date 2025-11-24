<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    public $timestamps = true;
    
    public function examinations()
    {
        return $this->hasMany(Examination::class);
    }
}
