<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">➕ Tambah Jurnal Kelas</h2>
    </x-slot>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('jurnal.store') }}">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium mb-1">Kelas</label>
                        <select name="kelas_id" class="w-full border rounded p-2" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }} - {{ $k->jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Mata Pelajaran</label>
                        <select name="mapel_id" class="w-full border rounded p-2" required>
                            <option value="">-- Pilih Mapel --</option>
                            @foreach($mapel as $m)
                                <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Tanggal</label>
                        <input type="date" name="tanggal" class="w-full border rounded p-2" required>
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Pertemuan Ke-</label>
                        <input type="text" name="pertemuan" class="w-full border rounded p-2" placeholder="Contoh: 1" required>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block font-medium mb-1">Materi Pembahasan</label>
                    <textarea name="materi" rows="3" class="w-full border rounded p-2" required></textarea>
                </div>
                <div class="mt-4">
                    <label class="block font-medium mb-1">Kegiatan</label>
                    <textarea name="kegiatan" rows="2" class="w-full border rounded p-2"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block font-medium mb-1">Kehadiran (Siswa Hadir/Jumlah)</label>
                        <input type="text" name="kehadiran" class="w-full border rounded p-2" placeholder="30/32">
                    </div>
                    <div>
                        <label class="font-medium">Kehadiran Guru</label>
                        <select name="kehadiran_guru" class="w-full mt-1 rounded-lg border-gray-300">
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Tidak Ada Keterangan">Tidak Ada Keterangan</option>
                            <option value="Digantikan">Digantikan Guru Lain</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Keterangan</label>
                        <input type="text" name="keterangan" class="w-full border rounded p-2" placeholder="Tidak ada">
                    </div>
                </div>
                <div class="mt-6 flex gap-2">
                    <a href="{{ route('jurnal.index') }}" class="px-4 py-2 bg-gray-300 rounded">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan Jurnal</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>