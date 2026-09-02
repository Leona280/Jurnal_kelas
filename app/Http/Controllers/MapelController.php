<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $mapel = Mapel::latest()->get();
        return view('mapel.index', compact('mapel'));
    }

    public function create()
    {
        return view('mapel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required',
            'kode_mapel' => 'required|unique:mapel',
        ]);
        Mapel::create($request->all());
        return redirect()->route('mapel.index')->with('success', 'Data Mapel Berhasil Disimpan!');
    }

    public function edit(Mapel $mapel)
    {
        return view('mapel.edit', compact('mapel'));
    }

    public function update(Request $request, Mapel $mapel)
    {
        $request->validate([
            'nama_mapel' => 'required',
            'kode_mapel' => 'required|unique:mapel,kode_mapel,'.$mapel->id,
        ]);
        $mapel->update($request->all());
        return redirect()->route('mapel.index')->with('success', 'Data Mapel Berhasil Diupdate!');
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        return redirect()->route('mapel.index')->with('success', 'Data Mapel Berhasil Dihapus!');
    }
}