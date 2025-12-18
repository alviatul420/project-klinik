<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Appointment;

class MedicalRecord extends Model
{
    protected $fillable = [
        'appointment_id', 'keluhan', 'diagnosis', 'treatment', 'notes', 'record_date'
    ];

     protected $casts = [
        'record_date' => 'datetime', //ini penting supaya bisa format()
    ];


    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
