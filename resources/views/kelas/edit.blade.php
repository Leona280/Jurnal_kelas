<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">✏️ Edit Kelas</h2>
    </x-slot>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('kelas.update', $kelas) }}">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block font-medium mb-1">Nama Kelas</label>
                    <input type="text" name="nama_kelas" value="{{ $kelas->nama_kelas }}" class="w-full border rounded p-2" required>
                </div>
                <div class="mb-4">
                    <label class="block font-medium mb-1">Jurusan</label>
                    <input type="text" name="jurusan" value="{{ $kelas->jurusan }}" class="w-full border rounded p-2">
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('kelas.index') }}" class="px-4 py-2 bg-gray-300 rounded">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>