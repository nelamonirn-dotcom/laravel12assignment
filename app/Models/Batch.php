<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $fillable =  ['name', 'round'];

    public function student()
    {
        return $this->hasMany(Student::class);
    }
}
