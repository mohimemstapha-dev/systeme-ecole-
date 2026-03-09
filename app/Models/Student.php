<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\ParentStudent;
use App\Models\Payement;
use App\Models\Attendance;
use App\Models\Grade;

class Student extends Model
{
    //
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function parent()
    {
        return $this->belongsTo(ParentStudent::class);
    }
    public function classroom()
    {
        return $this->belongsTo(ClassRoom::class);
    }
    public function payements()
    {
        return $this->hasMany(Payement::class);
    }
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
