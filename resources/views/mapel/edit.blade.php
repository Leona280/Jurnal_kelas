<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">✏️ Edit Mata Pelajaran</h2>
    </x-slot>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('mapel.update', $mapel) }}">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block font-medium mb-1">Kode Mapel</label>
                    <input type="text" name="kode_mapel" value="{{ $mapel->kode_mapel }}" class="w-full border rounded p-2" required>
                </div>
                <div class="mb-4">
                    <label class="block font-medium mb-1">Nama Mapel</label>
                    <input type="text" name="nama_mapel" value="{{ $mapel->nama_mapel }}" class="w-full border rounded p-2" required>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('mapel.index') }}" class="px-4 py-2 bg-gray-300 rounded">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>