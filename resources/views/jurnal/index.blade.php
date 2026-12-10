<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">📋 Daftar Jurnal Kelas</h2>
            {{-- HANYA SISWA yang bisa tambah jurnal --}}
            @if(auth()->user()->isSiswa())
                <a href="{{ route('jurnal.create') }}" 
                    class="px-5 py-2.5 bg-gradient-to-r from-emerald-700 to-green-700 text-white rounded-xl font-medium shadow-md hover:shadow-lg hover:from-emerald-800 hover:to-green-800 transition-all duration-200">
                    + Tambah Jurnal Baru
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        {{-- Pesan Notifikasi --}}
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center space-x-2">
                <span>✅</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 flex items-center space-x-2">
                <span>⚠️</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Tabel Jurnal --}}
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-md border border-blue-50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-800">
                            <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                            <th class="px-4 py-3 text-left font-semibold">Kelas</th>
                            <th class="px-4 py-3 text-left font-semibold">Mapel</th>
                            <th class="px-4 py-3 text-left font-semibold">Pertemuan</th>
                            <th class="px-4 py-3 text-left font-semibold">Materi</th>
                            <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-blue-50">
                        @foreach($jurnal as $item)
                        <tr class="hover:bg-blue-50/60 transition-colors">
                            <td class="px-4 py-3 text-gray-600">{{ $item->tanggal }}</td>
                            {{-- ✅ INI YANG SUDAH DIPERBAIKI: Tampilkan Kelas + Jurusan --}}
                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $item->kelas->nama_kelas }} {{ $item->kelas->jurusan ?? '' }}
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $item->mapel->nama_mapel }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $item->pertemuan }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ Str::limit($item->materi, 30) }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center space-x-2">
                                    {{-- Tombol Lihat — Semua Bisa --}}
                                    <a href="{{ route('jurnal.show', $item) }}" 
                                        class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg text-sm font-medium hover:bg-blue-100 transition-colors">
                                        👁️ Lihat
                                    </a>
                                    {{-- Tombol Edit: HANYA MUNCUL JIKA --}}
                                    {{-- 1. Admin ATAU --}}
                                    {{-- 2. Siswa pemilik jurnal DAN masih dalam 24 jam --}}
                                    @if(auth()->user()->isAdmin() || (auth()->user()->siswa_id == $item->siswa_id && now()->diffInHours($item->created_at) < 24))
                                        <a href="{{ route('jurnal.edit', $item) }}" 
                                            class="px-3 py-1.5 bg-amber-50 text-amber-700 rounded-lg text-sm font-medium hover:bg-amber-100 transition-colors">
                                            ✏️ Edit
                                        </a>
                                    @endif
                                    {{-- Tombol Hapus: HANYA ADMIN --}}
                                    @if(auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('jurnal.destroy', $item) }}" class="inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Yakin ingin menghapus jurnal ini?')"
                                                class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-sm font-medium hover:bg-red-100 transition-colors">
                                                🗑️ Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if(method_exists($jurnal, 'links'))
            <div class="mt-6">
                {{ $jurnal->links() }}
            </div>
        @endif
    </div>
</x-app-layout>