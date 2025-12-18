<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MedicalRecordController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('medicalRecord')->get();
        return view('doctor.rekam_medis.index', compact('appointments'));
    }

    public function create(Appointment $appointment)
    {
        return view('doctor.rekam_medis.create', compact('appointment'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'keluhan'       => 'required',
            'diagnosis'     => 'required',
            'treatment'     => 'nullable',
            'notes'         => 'nullable',
        ]);

        MedicalRecord::create([
            'appointment_id' => $request->appointment_id,
            'keluhan'       => $request->keluhan,
            'diagnosis'     => $request->diagnosis,
            'treatment'     => $request->treatment,
            'notes'         => $request->notes,
            'record_date'   => now(),
        ]);

        $appointment = Appointment::find($request->appointment_id);
        $appointment->status = 'Sudah diperiksa';
        $appointment->save();

        return redirect()->route('doctor.rekam_medis.index')
                         ->with('success', 'Rekam medis berhasil ditambahkan!');
    }

    public function generatePDF(Appointment $appointment)
    {
        $record = $appointment->medicalRecord;

        $pdf = Pdf::loadView('doctor.rekam_medis.pdf', compact('appointment', 'record'));
        return $pdf->download('Rekam-Medis-'.$appointment->id.'.pdf');
    }
}
