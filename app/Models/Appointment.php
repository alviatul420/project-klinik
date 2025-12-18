<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DoctorSchedule;
use App\Models\MedicalRecord;

class Appointment extends Model
{
    protected $fillable = [
        'nik', 'nama', 'tanggal_lahir', 'poli', 'status',
        'no_hp', 'payment_status', 'total_payment', 'schedule_id'
    ];

    // Relasi ke jadwal dokter
    public function schedule()
    {
        return $this->belongsTo(DoctorSchedule::class, 'schedule_id');
    }

    // Relasi ke rekam medis
    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class, 'appointment_id');
    }
}
