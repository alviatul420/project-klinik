<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    /**
     * Halaman pilih poli
     */
    public function choosePoli()
    {
        $poli = ['Umum', 'Gigi', 'Anak', 'Kandungan', 'THT', 'Mata'];
        return view('appointment.poli', compact('poli'));
    }

    /**
     * Form membuat janji berdasarkan poli
     */
    public function create()
    {
        return view('appointment.create');
    }

    /**
     * Simpan janji temu ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required',
            'nama' => 'required',
            'tanggal_lahir' => 'required|date',
            'poli' => 'required',
            'no_hp' => 'required',
        ]);

        Appointment::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'poli' => $request->poli,
            'no_hp' => $request->no_hp,
            'status' => 'Menunggu dikonfirmasi',
        ]);

        return redirect()->route('home')
            ->with('success', 'Janji temu berhasil dibuat! Silakan tunggu konfirmasi dokter.');
    }

    /**
     * Detail janji (opsional)
     */
    public function show($id)
    {
        $appointment = Appointment::findOrFail($id);
        return view('appointment.show', compact('appointment'));
    }

    /**
     * Edit janji (opsional)
     */
    public function edit($id)
    {
        $appointment = Appointment::findOrFail($id);
        return view('appointment.edit', compact('appointment'));
    }

    /**
     * Update janji (opsional)
     */
    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        $request->validate([
            'nik' => 'required',
            'nama' => 'required',
            'tanggal_lahir' => 'required|date',
            'poli' => 'required',
            'status' => 'required',
        ]);

        $appointment->update([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'poli' => $request->poli,
            'status' => $request->status,
        ]);

        return redirect()->route('dokter.pendaftaran.index')
            ->with('success', 'Janji pasien berhasil diperbarui!');
    }

    /**
     * Hapus janji (opsional)
     */
    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return redirect()->route('dokter.pendaftaran.index')
            ->with('success', 'Janji pasien berhasil dihapus!');
    }
}
