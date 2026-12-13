<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        $kelas = Kelas::latest()->get();

        return view('kelas.index', compact('kelas'));
    }

    public function create(): View
    {
        return view('kelas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:255'],
            'jurusan' => ['nullable', 'string', 'max:255'],
        ]);

        Kelas::create($data);

        return redirect()->route('kelas.index')->with('success', 'Data Kelas Berhasil Disimpan!');
    }

    public function edit(Kelas $kelas): View
    {
        return view('kelas.edit', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        $data = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:255'],
            'jurusan' => ['nullable', 'string', 'max:255'],
        ]);

        $kelas->update($data);

        return redirect()->route('kelas.index')->with('success', 'Data Kelas Berhasil Diupdate!');
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Data Kelas Berhasil Dihapus!');
    }
}
