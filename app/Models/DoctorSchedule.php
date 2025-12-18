<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorSchedule extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'doctor_name',
        'day',
        'start_time',
        'end_time',
    ];

    protected $dates = ['deleted_at'];
}
