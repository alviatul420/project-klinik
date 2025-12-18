<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Patient;
use App\Models\Appointment;

class PendaftaranController extends Controller
{
    /**
     * Tampilkan daftar pendaftaran pasien (Dashboard Resepsionis/Dokter)
     */
    public function index()
    {
        // Ambil semua pendaftaran pasien
        $registrations = Appointment::all();

        // Kirim data ke view resepsionis.pendaftaran.index
        return view('resepsionis.pendaftaran.index', compact('registrations'));
    }

    /**
     * Form tambah pendaftaran baru (dokter/resepsionis)
     */
    public function create()
    {
        $patients = Patient::all(); // ambil daftar pasien terdaftar
        return view('resepsionis.pendaftaran.create', compact('patients')); // kirim ke view
    }

    /**
     * Simpan pendaftaran baru (dokter/resepsionis)
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'patient_id' => 'nullable|exists:patients,id', // boleh kosong, tapi kalau ada harus valid
            'date' => 'required|date',
            'status' => 'required',
        ]);

        // Simpan data pendaftaran baru
        Registration::create([
            'patient_id' => $request->patient_id,
            'receptionist_id' => auth()->id() ?? null, // id resepsionis yang login
            'date' => $request->date,
            'status' => $request->status,
        ]);

        return redirect()->route('resepsionis.pendaftaran.index')
            ->with('success', 'Pendaftaran pasien berhasil dibuat!');
    }

    /**
     * Form tambah janji pasien umum (belum login)
     */
    public function createPublic()
    {
        return view('resepsionis.pendaftaran.public-create'); // form janji pasien umum
    }

    /**
     * Simpan janji pasien umum
     */
    public function storePublic(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required',
            'tanggal' => 'required|date',
            'keluhan' => 'required',
        ]);

        // Simpan janji pasien umum
        Registration::create([
            'patient_id' => null, // pasien umum belum terdaftar
            'receptionist_id' => null,
            'date' => $request->tanggal,
            'status' => 'Menunggu dikonfirmasi', // default status
        ]);

        return redirect()->route('home')
            ->with('success', 'Janji temu berhasil dibuat!');
    }

    /**
     * Form edit pendaftaran pasien
     */
    public function edit($id)
    {
        $registration = Registration::findOrFail($id); // ambil data pendaftaran
        $patients = Patient::all(); // ambil daftar pasien
        return view('resepsionis.pendaftaran.edit', compact('registration', 'patients'));
    }

    /**
     * Update data pendaftaran pasien
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'patient_id' => 'nullable|exists:patients,id',
            'date' => 'required|date',
            'status' => 'required',
        ]);

        // Cari pendaftaran berdasarkan ID
        $registration = Registration::findOrFail($id);

        // Update data pendaftaran
        $registration->update([
            'patient_id' => $request->patient_id,
            'receptionist_id' => auth()->id() ?? null,
            'date' => $request->date,
            'status' => $request->status,
        ]);

        return redirect()->route('resepsionis.pendaftaran.index')
            ->with('success', 'Data pendaftaran berhasil diupdate!');
    }

    /**
     * Hapus pendaftaran pasien
     */
    public function destroy($id)
    {
        $registration = Registration::findOrFail($id); // cari pendaftaran
        $registration->delete(); // hapus data

        return redirect()->route('resepsionis.pendaftaran.index')
            ->with('success', 'Data pendaftaran berhasil dihapus!');
    }
}
