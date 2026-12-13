<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JurnalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mapel_id' => ['required', 'exists:mapel,id'],
            'tanggal' => ['required', 'date'],
            'pertemuan' => ['required', 'string', 'max:255'],
            'materi' => ['required', 'string'],
            'kegiatan' => ['nullable', 'string'],
            'kehadiran' => ['nullable', 'string', 'max:255'],
            'kehadiran_guru' => ['required', 'in:Hadir,Izin,Tidak Ada Keterangan,Digantikan'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    public function index(): View
    {
        $user = auth()->user();

        $query = Jurnal::with(['siswa', 'kelas', 'mapel'])->latest();

        if (! $user->isAdmin()) {
            // siswa_id null → 0 supaya tidak menampilkan data apa pun
            $query->where('siswa_id', $user->siswa_id ?? 0);
        }

        return view('jurnal.index', ['jurnal' => $query->paginate(10)]);
    }

    public function create(): View|RedirectResponse
    {
        if ($redirect = $this->pastikanSiswaTerhubung()) {
            return $redirect;
        }

        return view('jurnal.create', [
            'kelas' => Kelas::all(),
            'mapel' => Mapel::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($redirect = $this->pastikanSiswaTerhubung()) {
            return $redirect;
        }

        $data = $request->validate($this->rules());

        Jurnal::create($data + [
            'user_id' => auth()->id(),
            'siswa_id' => auth()->user()->siswa_id,
        ]);

        return redirect()->route('jurnal.index')->with('success', 'Jurnal Berhasil Disimpan!');
    }

    public function show(Jurnal $jurnal): View
    {
        $user = auth()->user();

        abort_unless(
            $user->isAdmin() || ($user->siswa_id !== null && (int) $user->siswa_id === (int) $jurnal->siswa_id),
            403,
            'Jurnal ini bukan milikmu!'
        );

        $jurnal->load(['siswa', 'kelas', 'mapel']);

        return view('jurnal.show', compact('jurnal'));
    }

    public function edit(Jurnal $jurnal): View|RedirectResponse
    {
        if (! $jurnal->bisaDiubahOleh(auth()->user())) {
            return redirect()->route('jurnal.index')->with('error', 'Tidak dapat diedit! Batas waktu telah lewat.');
        }

        return view('jurnal.edit', [
            'jurnal' => $jurnal,
            'kelas' => Kelas::all(),
            'mapel' => Mapel::all(),
        ]);
    }

    public function update(Request $request, Jurnal $jurnal): RedirectResponse
    {
        if (! $jurnal->bisaDiubahOleh(auth()->user())) {
            return redirect()->route('jurnal.index')->with('error', 'Tidak dapat diedit! Batas waktu telah lewat.');
        }

        $jurnal->update($request->validate($this->rules()));

        return redirect()->route('jurnal.index')->with('success', 'Jurnal Berhasil Diupdate!');
    }

    public function destroy(Jurnal $jurnal): RedirectResponse
    {
        if (! auth()->user()->isAdmin()) {
            return redirect()->route('jurnal.index')->with('error', 'Hanya Admin yang boleh menghapus!');
        }

        $jurnal->delete();

        return redirect()->route('jurnal.index')->with('success', 'Jurnal Berhasil Dihapus!');
    }

    private function pastikanSiswaTerhubung(): ?RedirectResponse
    {
        $user = auth()->user();

        if (! $user->isSiswa() || $user->siswa_id === null) {
            return redirect()->route('jurnal.index')
                ->with('error', 'Hanya akun siswa yang terhubung ke data siswa yang bisa membuat jurnal.');
        }

        return null;
    }
}
