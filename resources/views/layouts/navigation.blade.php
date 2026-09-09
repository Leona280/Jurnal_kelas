<nav x-data="{ open: false }" class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-blue-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo & Brand -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                    <span class="text-2xl">📚</span>
                    <span class="font-bold text-xl text-blue-800 tracking-wide">Jurnal Kelas</span>
                </a>
            </div>

            <!-- Navigasi Link -->
            <div class="hidden space-x-1 md:flex items-center">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                    class="px-4 py-2 rounded-lg transition-all duration-200 hover:bg-blue-100 hover:text-blue-700">
                    🏠 Dashboard
                </x-nav-link>

                {{-- === MENU KHUSUS ADMIN SAJA === --}}
                @if(auth()->user()->isAdmin())
                    <x-nav-link :href="route('kelas.index')" :active="request()->routeIs('kelas.*')" 
                        class="px-4 py-2 rounded-lg transition-all duration-200 hover:bg-blue-100 hover:text-blue-700">
                        🏫 Data Kelas
                    </x-nav-link>
                    <x-nav-link :href="route('mapel.index')" :active="request()->routeIs('mapel.*')" 
                        class="px-4 py-2 rounded-lg transition-all duration-200 hover:bg-blue-100 hover:text-blue-700">
                        📖 Mata Pelajaran
                    </x-nav-link>
                    <x-nav-link :href="route('siswa.index')" :active="request()->routeIs('siswa.*')" 
                        class="px-4 py-2 rounded-lg transition-all duration-200 hover:bg-blue-100 hover:text-blue-700">
                        👨‍🎓 Data Siswa
                    </x-nav-link>
                @endif
                {{-- === AKHIR MENU ADMIN === --}}

                {{-- Menu Jurnal — Bisa dilihat SEMUA --}}
                <x-nav-link :href="route('jurnal.index')" :active="request()->routeIs('jurnal.*')" 
                    class="px-4 py-2 rounded-lg transition-all duration-200 hover:bg-blue-100 hover:text-blue-700">
                    📋 Jurnal Kelas
                </x-nav-link>
            </div>

            <!-- Dropdown Profil -->
            <div class="hidden md:flex items-center ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center space-x-2 px-3 py-2 rounded-lg border border-blue-200 bg-white text-blue-700 hover:bg-blue-50 transition-all">
                            <span class="w-8 h-8 rounded-full bg-blue-500 text-white flex items-center justify-center text-sm font-bold">
                                {{ mb_substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="hover:bg-blue-50">
                            ⚙️ Pengaturan Profil
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" class="hover:bg-red-50 text-red-600"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                🚪 Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Mobile -->
            <div class="-me-2 flex items-center md:hidden">
                <button @click="open = ! open" class="p-2 rounded-lg text-blue-600 hover:bg-blue-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" stroke-linecap="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div :class="{'block': open, 'hidden': ! open}" class="md:hidden bg-white border-t border-blue-100">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">🏠 Dashboard</x-responsive-nav-link>

            {{-- MENU KHUSUS ADMIN SAJA (Mobile) --}}
            @if(auth()->user()->isAdmin())
                <x-responsive-nav-link :href="route('kelas.index')" :active="request()->routeIs('kelas.*')">🏫 Data Kelas</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mapel.index')" :active="request()->routeIs('mapel.*')">📖 Mata Pelajaran</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('siswa.index')" :active="request()->routeIs('siswa.*')">👨‍🎓 Data Siswa</x-responsive-nav-link>
            @endif

            {{-- Menu Jurnal — Bisa dilihat SEMUA --}}
            <x-responsive-nav-link :href="route('jurnal.index')" :active="request()->routeIs('jurnal.*')">📋 Jurnal Kelas</x-responsive-nav-link>
        </div>
    </div>
</nav>