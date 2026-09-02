<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JurnalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $jurnals = Jurnal::with(['kelas', 'mapel', 'user'])->latest()->paginate(10);
        return view('jurnal.index', compact('jurnals'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $mapel = Mapel::all();
        return view('jurnal.create', compact('kelas', 'mapel'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exist:kelas,id',
            'mapel_id' => 'required|exist:mapel,id',
            'tanggal' => 'required|date',
            'pertemuan' => 'required|string',
            'materi' => 'required|string',
            'kegiatan' => 'nullable|string',
            'kehadiran' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        auth()->user()->jurnal()->create($validated);
        return redirect()->route('jurnal.index')->with('success');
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
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mapel,id',
            'tanggal' => 'required|date',
            'pertemuan' => 'required|string',
            'materi' => 'required|string',
            'kegiatan' => 'nullable|string',
            'kehadiran' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        $jurnal->update($validated);
        return redirect()->route('jurnal.index')->with('success');
    }

    public function destroy(Jurnal $jurnal)
    {
        $jurnal->delete();
        return redirect()->route('jurnal.index')->with('success');
    }
}
