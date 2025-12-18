<?php

namespace App\Http\Controllers;

use App\Exports\DoctorScheduleExport;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReceptionistController extends Controller
{
    // =========================
    // DASHBOARD
    // =========================
    public function dashboard()
    {
        $appointmentsCount = Appointment::count(); // total semua appointment
        $doctorsCount = Doctor::count();           // total dokter

        return view('resepsionis.dashboard', compact('appointmentsCount', 'doctorsCount'));
    }

    public function chart()
    {
        return response()->json([
            'pie' => [
                Appointment::where('status', 'Sudah diperiksa')->count(),
                Appointment::where('status', '!=', 'Sudah diperiksa')->count(),
            ],
            'bar' => Appointment::selectRaw('poli, COUNT(*) as total')
                ->groupBy('poli')
                ->pluck('total', 'poli'),
        ]);
    }

    // =========================
    // PENDAFTARAN PASIEN (TANPA CRUD)
    // =========================
    public function index()
    {
        // Ambil appointment yang belum dikonfirmasi dokter, terbaru pertama
        $registrations = Appointment::where('status', '!=', 'Dikonfirmasi Dokter')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('resepsionis.pendaftaran.index', compact('registrations'));
    }

    // Kirim pasien ke dokter
    public function kirimKeDokter($id)
    {
        $appointment = Appointment::findOrFail($id);

        // Tarif berdasarkan poli
        $tarif = [
            'Umum' => 50000,
            'Gigi' => 75000,
            'Anak' => 60000,
        ];

        $appointment->status = 'Dikirim ke dokter';
        $appointment->total_payment = $tarif[$appointment->poli] ?? 50000; // default 50k
        $appointment->save();

        return redirect()
            ->route('resepsionist.pendaftaran.index')
            ->with('success', 'Pasien berhasil dikirim ke dokter! Total bayar: Rp '.$appointment->total_payment);
    }

    // Hapus appointment
    public function destroy($id)
    {
        Appointment::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }

    // =========================
    // CRUD JADWAL DOKTER
    // =========================
    public function jadwalIndex()
    {
        $schedules = DoctorSchedule::all(); // ambil semua jadwal dokter

        return view('resepsionis.jadwal.index', compact('schedules'));
    }

    public function jadwalCreate()
    {
        $doctors = Doctor::all(); // ambil daftar dokter

        return view('resepsionis.jadwal.create', compact('doctors'));
    }

    public function jadwalStore(Request $request)
    {
        // Validasi input
        $request->validate([
            'doctor_name' => 'required|string',
            'day' => 'required',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        DoctorSchedule::create([
            'doctor_name' => $request->doctor_name,
            'day' => $request->day,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()->route('resepsionist.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function jadwalEdit($id)
    {
        $schedule = DoctorSchedule::findOrFail($id);
        $doctors = Doctor::all();

        return view('resepsionis.jadwal.edit', compact('schedule', 'doctors'));
    }

    public function jadwalUpdate(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'doctor_name' => 'required|string',
            'day' => 'required',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        $schedule = DoctorSchedule::findOrFail($id);
        $schedule->update([
            'doctor_name' => $request->doctor_name,
            'day' => $request->day,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()->route('resepsionist.jadwal.index')->with('success', 'Jadwal berhasil diperbarui');
    }

    public function jadwalDestroy($id)
    {
        $schedule = DoctorSchedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('resepsionist.jadwal.index')->with('success', 'Jadwal berhasil dihapus');
    }

    // Lihat jadwal yang sudah dihapus (Trash)
    public function jadwalTrash()
    {
        $trashSchedules = DoctorSchedule::onlyTrashed()->get();

        return view('resepsionis.jadwal.trash', compact('trashSchedules'));
    }

    // Restore jadwal dari trash
    public function jadwalRestore($id)
    {
        $schedule = DoctorSchedule::onlyTrashed()->findOrFail($id);
        $schedule->restore();

        return redirect()->route('resepsionist.jadwal.trash')->with('success', 'Jadwal berhasil dikembalikan!');
    }

    // Hapus permanen jadwal dari trash
    public function jadwalDeletePermanent($id)
    {
        $schedule = DoctorSchedule::onlyTrashed()->findOrFail($id);
        $schedule->forceDelete();

        return redirect()->back()->with('success', 'Jadwal berhasil dihapus permanen!');
    }

    // Export jadwal dokter ke Excel
    public function jadwalExport()
    {
        return Excel::download(new DoctorScheduleExport, 'jadwal_dokter.xlsx');
    }

    // Konfirmasi pembayaran pasien
    public function bayar($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->payment_status = 'Sudah dibayar';
        $appointment->save();

        return redirect()->back()->with('success', 'Pembayaran berhasil!');
    }

    // Cetak tiket pasien ke PDF
    public function tiketPdf($id)
    {
        $appointment = Appointment::findOrFail($id); // ambil data appointment
        $pdf = Pdf::loadView('tiket.cetak', compact('appointment'));

        return $pdf->download('tiket_'.$appointment->id.'.pdf');
    }
}
