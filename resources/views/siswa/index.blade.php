<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">👨‍🎓 Data Siswa</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('siswa.create') }}" class="px-4 py-2 bg-green-700 text-white rounded mb-4 inline-block hover:bg-green-800">+ Tambah Siswa</a>
                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
                @endif
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">No</th>
                            <th class="border p-2">NIS</th>
                            <th class="border p-2">Nama Siswa</th>
                            <th class="border p-2">Kelas</th>
                            <th class="border p-2">Jenis Kelamin</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswa as $s)
                        <tr>
                            <td class="border p-2">{{ $siswa->firstItem() + $loop->index }}</td>
                            <td class="border p-2">{{ $s->nis }}</td>
                            <td class="border p-2">{{ $s->nama_siswa }}</td>
                            <td class="border p-2">{{ $s->kelas->nama_kelas }}</td>
                            <td class="border p-2">{{ $s->jenis_kelamin }}</td>
                            <td class="border p-2">
                                <a href="{{ route('siswa.edit', $s) }}" class="text-yellow-600">Edit</a> |
                                <form method="POST" action="{{ route('siswa.destroy', $s) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $siswa->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
