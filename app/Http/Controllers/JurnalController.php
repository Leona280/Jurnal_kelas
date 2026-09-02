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

    public function index()
    {
        $jurnal = Jurnal::with(['kelas', 'mapel', 'user'])->latest()->paginate(10);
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

        $jurnal = new Jurnal();
        $jurnal->user_id = auth()->id();
        $jurnal->kelas_id = $request->kelas_id;
        $jurnal->mapel_id = $request->mapel_id;
        $jurnal->tanggal = $request->tanggal;
        $jurnal->pertemuan = $request->pertemuan;
        $jurnal->materi = $request->materi;
        $jurnal->kegiatan = $request->kegiatan;
        $jurnal->kehadiran = $request->kehadiran;
        $jurnal->keterangan = $request->keterangan;
        $jurnal->save();

        return redirect()->route('jurnal.index')->with('success', 'Jurnal Berhasil Disimpan!');
    }

    public function show(Jurnal $jurnal)
    {
        return view('jurnal.show', compact('jurnal'));
    }

    public function edit(Jurnal $jurnal)
    {
        $kelas = Kelas::all();
        $mapel = Mapel::all();
        return view('jurnal.edit', compact('jurnal', 'kelas', 'mapel'));
    }

    public function update(Request $request, Jurnal $jurnal)
    {
        $request->validate([
            'kelas_id' => 'required',
            'mapel_id' => 'required',
            'tanggal' => 'required|date',
            'pertemuan' => 'required',
            'materi' => 'required',
        ]);

        $jurnal->update([
            'kelas_id' => $request->kelas_id,
            'mapel_id' => $request->mapel_id,
            'tanggal' => $request->tanggal,
            'pertemuan' => $request->pertemuan,
            'materi' => $request->materi,
            'kegiatan' => $request->kegiatan,
            'kehadiran' => $request->kehadiran,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jurnal.index')->with('success', 'Jurnal Berhasil Diupdate!');
    }

    public function destroy(Jurnal $jurnal)
    {
        $jurnal->delete();
        return redirect()->route('jurnal.index')->with('success', 'Jurnal Berhasil Dihapus!');
    }
}