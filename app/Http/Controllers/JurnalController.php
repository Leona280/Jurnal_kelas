<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\Request;

class JurnalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Cek boleh edit? = dalam 24 jam terakhir
    private function bolehEdit($jurnal)
    {
        return now()->diffInHours($jurnal->created_at) < 24;
    }

    public function index()
    {
        if (auth()->user()->isAdmin()) {
            // Admin: Lihat SEMUA jurnal
            $jurnal = Jurnal::with(['siswa', 'kelas', 'mapel'])
                ->latest()
                ->paginate(10);
        } else {
            // Siswa: Lihat MILIKNYA SAJA & sesuai kelasnya
            $jurnal = Jurnal::where('siswa_id', auth()->user()->siswa_id)
                ->with(['siswa', 'kelas', 'mapel'])
                ->latest()
                ->paginate(10);
        }
        return view('jurnal.index', compact('jurnal'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $mapel = Mapel::all();
        return view('jurnal.create', compact('kelas', 'mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'mapel_id' => 'required',
            'tanggal' => 'required|date',
            'pertemuan' => 'required',
            'materi' => 'required',
        ]);

        Jurnal::create([
            'siswa_id' => auth()->user()->siswa_id, // ← Otomatis dari akun yang login!
            'kelas_id' => $request->kelas_id,
            'mapel_id' => $request->mapel_id,
            'tanggal' => $request->tanggal,
            'pertemuan' => $request->pertemuan,
            'materi' => $request->materi,
            'kegiatan' => $request->kegiatan,
            'kehadiran' => $request->kehadiran,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jurnal.index')->with('success', 'Jurnal Berhasil Disimpan!');
    }

    public function show(Jurnal $jurnal)
    {
        if (!auth()->user()->isAdmin()) {
            if (auth()->user()->siswa_id != $jurnal->siswa_id) {
                abort(403, 'Jurnal ini bukan milikmu!');
            }
        }
        
        return view('jurnal.show', compact('jurnal'));
    }

    public function edit(Jurnal $jurnal)
    {
        // Siswa hanya boleh edit miliknya & dalam 24 jam
        if (!auth()->user()->isAdmin()) {
            if ($jurnal->siswa_id !== auth()->user()->siswa_id || !$this->bolehEdit($jurnal)) {
                return redirect()->route('jurnal.index')->with('error', 'Tidak dapat diedit! Batas waktu telah lewat.');
            }
        }

        $kelas = Kelas::all();
        $mapel = Mapel::all();
        return view('jurnal.edit', compact('jurnal', 'kelas', 'mapel'));
    }

    public function update(Request $request, Jurnal $jurnal)
    {
        // Siswa hanya boleh edit miliknya & dalam 24 jam
        if (!auth()->user()->isAdmin()) {
            if ($jurnal->siswa_id !== auth()->user()->siswa_id || !$this->bolehEdit($jurnal)) {
                return redirect()->route('jurnal.index')->with('error', 'Tidak dapat diedit! Batas waktu telah lewat.');
            }
        }

        $request->validate([
            'kelas_id' => 'required',
            'mapel_id' => 'required',
            'tanggal' => 'required|date',
            'pertemuan' => 'required',
            'materi' => 'required',
        ]);

        $jurnal->update($request->all());
        return redirect()->route('jurnal.index')->with('success', 'Jurnal Berhasil Diupdate!');
    }

    public function destroy(Jurnal $jurnal)
    {
        // Hanya Admin yang boleh hapus
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('jurnal.index')->with('error', 'Hanya Admin yang boleh menghapus!');
        }

        $jurnal->delete();
        return redirect()->route('jurnal.index')->with('success', 'Jurnal Berhasil Dihapus!');
    }
}