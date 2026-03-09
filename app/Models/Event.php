<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    //

    protected $fillable = ["title" ,"location","status","event_date", "category",  "description"];
}
