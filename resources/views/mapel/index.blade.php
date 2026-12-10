<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">📖 Data Mata Pelajaran</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('mapel.create') }}" class="px-4 py-2 bg-green-700 text-white rounded mb-4 inline-block hover:bg-green-800">+ Tambah Mapel</a>
                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
                @endif
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">No</th>
                            <th class="border p-2">Kode Mapel</th>
                            <th class="border p-2">Nama Mapel</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mapel as $m)
                        <tr>
                            <td class="border p-2">{{ $loop->iteration }}</td>
                            <td class="border p-2">{{ $m->kode_mapel }}</td>
                            <td class="border p-2">{{ $m->nama_mapel }}</td>
                            <td class="border p-2">
                                <a href="{{ route('mapel.edit', $m) }}" class="text-yellow-600">Edit</a> |
                                <form method="POST" action="{{ route('mapel.destroy', $m) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>