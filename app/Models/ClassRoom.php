<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Level;
class ClassRoom extends Model
{
    //

    public function level()
    {
        return $this->belongsTo(Level::class);
    }
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
