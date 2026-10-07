<?php

namespace App\Http\Controllers;

use App\Models\JadwalApel;
use Illuminate\Http\Request;

class JadwalApelController extends Controller
{
    // =========================
    // PEGAWAI
    // =========================
public function index()
{
    $jadwals = JadwalApel::all()
        ->sort(function ($a, $b) {
            $urutan = [
                'Aktif' => 0,
                'Akan Datang' => 1,
                'Selesai' => 2,
            ];

            $statusA = $a->status_otomatis;
            $statusB = $b->status_otomatis;

            if ($urutan[$statusA] !== $urutan[$statusB]) {
                return $urutan[$statusA] <=> $urutan[$statusB];
            }

            $waktuA = $a->tanggal->format('Y-m-d') . ' ' . $a->jam_mulai;
            $waktuB = $b->tanggal->format('Y-m-d') . ' ' . $b->jam_mulai;

            return $statusA === 'Selesai'
                ? $waktuB <=> $waktuA
                : $waktuA <=> $waktuB;
        })
        ->values();

    return view('pegawai.jadwal', compact('jadwals'));
}


    // =========================
    // ADMIN
    // =========================

    public function adminIndex()
    {
        $jadwals = JadwalApel::orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'desc')
            ->get();

        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        return view('admin.jadwal.create');
    }

    public function store(Request $request)
    {
$data = $request->validate([
    'nama_kegiatan' => 'required|string|max:255',
    'deskripsi' => 'nullable|string',
    'tanggal' => 'required|date',
    'jam_mulai' => 'required|date_format:H:i',
    'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
    'lokasi' => 'required|string|max:255',
]);

        JadwalApel::create($data);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal apel berhasil ditambahkan.');
    }

    public function edit(JadwalApel $jadwal)
    {
        return view('admin.jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, JadwalApel $jadwal)
    {
$data = $request->validate([
    'nama_kegiatan' => 'required|string|max:255',
    'deskripsi' => 'nullable|string',
    'tanggal' => 'required|date',
    'jam_mulai' => 'required|date_format:H:i',
    'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
    'lokasi' => 'required|string|max:255',
]);

        $jadwal->update($data);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal apel berhasil diperbarui.');
    }

    public function destroy(JadwalApel $jadwal)
    {
        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal apel berhasil dihapus.');
    }
}