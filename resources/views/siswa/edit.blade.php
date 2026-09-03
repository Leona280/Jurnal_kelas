<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">✏️ Edit Data Siswa</h2>
    </x-slot>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('siswa.update', $siswa) }}">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block font-medium mb-1">NIS</label>
                    <input type="text" name="nis" value="{{ $siswa->nis }}" class="w-full border rounded p-2" required>
                </div>
                <div class="mb-4">
                    <label class="block font-medium mb-1">Nama Siswa</label>
                    <input type="text" name="nama_siswa" value="{{ $siswa->nama_siswa }}" class="w-full border rounded p-2" required>
                </div>
                <div class="mb-4">
                    <label class="block font-medium mb-1">Kelas</label>
                    <select name="kelas_id" class="w-full border rounded p-2" required>
                        @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ $siswa->kelas_id == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }} - {{ $k->jurusan }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block font-medium mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full border rounded p-2" required>
                        <option value="Laki-laki" {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block font-medium mb-1">Alamat</label>
                    <textarea name="alamat" rows="3" class="w-full border rounded p-2">{{ $siswa->alamat }}</textarea>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('siswa.index') }}" class="px-4 py-2 bg-gray-300 rounded">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>