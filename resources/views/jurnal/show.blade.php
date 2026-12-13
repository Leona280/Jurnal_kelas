<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">📄 Detail Jurnal Kelas</h2>
    </x-slot>

    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <p class="text-sm text-gray-500">Tanggal</p>
                    <p class="font-medium">{{ $jurnal->tanggal }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pertemuan</p>
                    <p class="font-medium">{{ $jurnal->pertemuan }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Kelas</p>
                    <p class="font-medium">{{ $jurnal->kelas->nama_kelas }} - {{ $jurnal->kelas->jurusan }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Mata Pelajaran</p>
                    <p class="font-medium">{{ $jurnal->mapel->nama_mapel }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Dibuat Oleh</p>
                    <p class="font-medium">{{ $jurnal->siswa->nama_siswa ?? 'Tidak Diketahui' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Kehadiran</p>
                    <p class="font-medium">{{ $jurnal->kehadiran ?? '-' }}</p>
                </div>
            </div>

            <div class="border-t pt-4 mt-2">
                <p class="text-sm text-gray-500">Kehadiran Guru</p>
                <p class="font-medium">{{ $jurnal->kehadiran_guru ?? 'Tidak Ada Keterangan' }}</p>
            </div>

            <div class="border-t pt-4 mt-2">
                <p class="text-sm text-gray-500">Materi Pembahasan</p>
                <p class="font-medium mt-1 whitespace-pre-wrap">{{ $jurnal->materi }}</p>
            </div>

            @if($jurnal->kegiatan)
            <div class="border-t pt-4 mt-4">
                <p class="text-sm text-gray-500">Kegiatan</p>
                <p class="font-medium mt-1 whitespace-pre-wrap">{{ $jurnal->kegiatan }}</p>
            </div>
            @endif

            @if($jurnal->keterangan)
            <div class="border-t pt-4 mt-4">
                <p class="text-sm text-gray-500">Keterangan</p>
                <p class="font-medium mt-1">{{ $jurnal->keterangan }}</p>
            </div>
            @endif

            <div class="mt-6 flex gap-2">
                <a href="{{ route('jurnal.index') }}" class="px-4 py-2 bg-gray-300 rounded">Kembali</a>
                @if($jurnal->bisaDiubahOleh(auth()->user()))
                    <a href="{{ route('jurnal.edit', $jurnal) }}" class="px-4 py-2 bg-amber-700 text-white rounded hover:bg-amber-800">Edit</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('jurnal.destroy', $jurnal) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded" onclick="return confirm('Yakin ingin menghapus jurnal ini?')">Hapus</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
