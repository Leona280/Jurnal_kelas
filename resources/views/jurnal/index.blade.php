<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📋 Daftar Jurnal Kelas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('jurnal.create') }}" class="px-4 py-2 bg-green-600 text-white rounded mb-4 inline-block">
                    + Tambah Jurnal Baru
                </a>

                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2">Tanggal</th>
                                <th class="border p-2">Kelas</th>
                                <th class="border p-2">Mapel</th>
                                <th class="border p-2">Pertemuan</th>
                                <th class="border p-2">Materi</th>
                                <th class="border p-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jurnals as $jurnal)
                            <tr>
                                <td class="border p-2">{{ $jurnal->tanggal }}</td>
                                <td class="border p-2">{{ $jurnal->kelas->nama_kelas }}</td>
                                <td class="border p-2">{{ $jurnal->mapel->nama_mapel }}</td>
                                <td class="border p-2">{{ $jurnal->pertemuan }}</td>
                                <td class="border p-2">{{ Str::limit($jurnal->materi, 30) }}</td>
                                <td class="border p-2">
                                    <a href="{{ route('jurnal.show', $jurnal) }}" class="text-blue-600">Lihat</a> |
                                    <a href="{{ route('jurnal.edit', $jurnal) }}" class="text-yellow-600">Edit</a> |
                                    <form method="POST" action="{{ route('jurnal.destroy', $jurnal) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600" onclick="return confirm('Hapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $jurnals->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>