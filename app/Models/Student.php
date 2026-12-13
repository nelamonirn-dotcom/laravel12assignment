<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'gender',
        'batch_id'
    ];

    public function batch(){
        return $this->belongsTo(Batch::class);
    }
}
