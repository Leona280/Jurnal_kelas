<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">➕ Tambah Siswa</h2>
    </x-slot>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('siswa.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="block font-medium mb-1">NIS</label>
                    <input type="text" name="nis" class="w-full border rounded p-2" placeholder="Nomor Induk Siswa" required>
                </div>
                <div class="mb-4">
                    <label class="block font-medium mb-1">Nama Siswa</label>
                    <input type="text" name="nama_siswa" class="w-full border rounded p-2" required>
                </div>
                <div class="mb-4">
                    <label class="block font-medium mb-1">Kelas</label>
                    <select name="kelas_id" class="w-full border rounded p-2" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }} - {{ $k->jurusan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block font-medium mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full border rounded p-2" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block font-medium mb-1">Alamat</label>
                    <textarea name="alamat" rows="3" class="w-full border rounded p-2"></textarea>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('siswa.index') }}" class="px-4 py-2 bg-gray-300 rounded">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>