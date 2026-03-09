<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ClassRoom;
class Level extends Model
{
    //



    public function classrooms()
    {
        return $this->hasMany(ClassRoom::class);
    }
}
