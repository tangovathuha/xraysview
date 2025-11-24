<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProcedureResult extends Model
{
    public $timestamps = true;
    public function procedure() {
        return $this->belongsTo(Procedure::class);
    }
}
