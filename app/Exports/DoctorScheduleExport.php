<?php

namespace App\Exports;

use App\Models\DoctorSchedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DoctorScheduleExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;

    public function collection()
    {
        // Ambil semua jadwal dokter yang aktif (non-trashed)
        return DoctorSchedule::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Dokter',
            'Hari',
            'Jam Mulai',
            'Jam Selesai'
        ];
    }

    public function map($schedule): array
    {
        return [
            ++$this->key,
            $schedule->doctor_name,
            $schedule->day,
            $schedule->start_time,
            $schedule->end_time
        ];
    }
}
