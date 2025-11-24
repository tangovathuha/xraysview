<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Examination extends Model
{

    public $timestamps = true;
    
    protected $fillable = [
        'user_id',
        'facility_id',
        'date',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function facility() {
        return $this->belongsTo(Facility::class);
    }

    public function procedures(): HasMany{
        return $this->hasMany(Procedure::class);
    }
}
