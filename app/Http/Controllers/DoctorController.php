<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    // Halaman dashboard dokter
    public function dashboard()
    {
        $menunggu = Appointment::where('status', 'Dikirim ke dokter')->count();
        $selesai = Appointment::where('status', 'Sudah diperiksa')->count();
        $patients = Appointment::where('status', 'Dikirim ke dokter')->get();

        return view('doctor.dashboard', compact('menunggu', 'selesai', 'patients'));
    }

    // Halaman daftar rekam medis
    public function rekamMedis()
    {
        $appointments = Appointment::all();

        return view('doctor.rekam_medis.index', compact('appointments'));
    }

    // Form tambah / edit rekam medis
    public function formMedicalRecord($id)
    {
        $appointment = Appointment::findOrFail($id);
        $record = $appointment->medicalRecord; // bisa null

        return view('doctor.rekam_medis.form', compact('appointment', 'record'));
    }

    // Simpan / update rekam medis
    public function storeMedicalRecord(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'record_date' => 'required|date',
            'keluhan' => 'required|string',
            'diagnosa' => 'required|string',
            'tindakan' => 'nullable|string',
            'resep' => 'nullable|string',
        ]);

        MedicalRecord::updateOrCreate(
            ['appointment_id' => $request->appointment_id],
            [
                'record_date' => $request->record_date,
                'complaint' => $request->keluhan,
                'diagnosis' => $request->diagnosa,
                'treatment' => $request->tindakan,
                'prescription' => $request->resep,
            ]
        );

        return redirect()->route('doctor.rekam-medis')
            ->with('success', 'Rekam medis berhasil disimpan.');
    }

    // Generate PDF rekam medis
    public function generatePdf($id)
    {
        $appointment = Appointment::findOrFail($id);
        $record = $appointment->medicalRecord;

        $pdf = Pdf::loadView('doctor.rekam_medis.pdf', compact('appointment', 'record'));

        return $pdf->download('rekam_medis_'.$appointment->id.'.pdf'); // atau ->stream()
    }

    // Halaman daftar pasien untuk konfirmasi
    public function konfirmasiList()
    {
        $patients = Appointment::where('status', 'Dikirim ke dokter')->get();

        return view('doctor.konfirmasi', compact('patients'));
    }

    // Aksi konfirmasi pasien
    public function konfirmasiAction(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $ap = Appointment::findOrFail($id);
        $ap->status = $request->status;

        if ($request->status === 'Dikonfirmasi Dokter') {
            $ap->total_payment = 50000;
            $ap->payment_status = 'Belum dibayar';
        } else {
            $ap->total_payment = 0;
            $ap->payment_status = 'Tidak berlaku';
        }

        $ap->save();

        // Generate PDF konfirmasi
        $pdf = Pdf::loadView('pdf.konfirmasi', compact('ap'));
        $filename = 'konfirmasi-'.$ap->id.'.pdf';
        $pdf->save(public_path($filename));

        // Kirim WA
        return $this->sendToWa($ap, $filename);
    }

    // Fungsi kirim WA
    public function sendToWa($ap, $filename)
    {
        $link = url($filename);
        $no = preg_replace('/^0/', '62', $ap->no_hp);
        $pesan = "Halo *{$ap->nama}*, berikut konfirmasi janji temu kamu.\n\nFile PDF: $link";

        return redirect("https://wa.me/{$no}?text=".urlencode($pesan));
    }
}
