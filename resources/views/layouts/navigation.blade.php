<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="font-bold text-gray-800">
                    SIMLAB-RPL
                </a>

                <div class="hidden sm:flex space-x-8">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    @if(auth()->user()->role === 'laboran')
                        <x-nav-link :href="route('barang.index')" :active="request()->routeIs('barang.*')">
                            Inventaris Barang
                        </x-nav-link>
                        <x-nav-link :href="url('/admin/peminjaman')" :active="request()->is('admin/peminjaman*')">
                            Peminjaman
                        </x-nav-link>
                    @endif

                    @if(auth()->user()->role === 'siswa')
                        <x-nav-link :href="route('katalog.index')" :active="request()->routeIs('katalog.*')">
                            Katalog
                        </x-nav-link>
                        <x-nav-link :href="route('riwayat.index')" :active="request()->routeIs('riwayat.*')">
                            Riwayat Pinjam
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="px-3 py-2 text-sm text-gray-600">
                            {{ Auth::user()->name }} ▼
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = !open" class="p-2 text-gray-500">
                    Menu
                </button>
            </div>
        </div>
    </div>

    <div :class="open ? 'block' : 'hidden'" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            @if(auth()->user()->role === 'laboran')
                <x-responsive-nav-link :href="route('barang.index')" :active="request()->routeIs('barang.*')">
                    Inventaris Barang
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="url('/admin/peminjaman')" :active="request()->is('admin/peminjaman*')">
                    Peminjaman
                </x-responsive-nav-link>
            @endif

            @if(auth()->user()->role === 'siswa')
                <x-responsive-nav-link :href="route('katalog.index')" :active="request()->routeIs('katalog.*')">
                    Katalog
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('riwayat.index')" :active="request()->routeIs('riwayat.*')">
                    Riwayat Pinjam
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4 font-medium text-gray-800">
                {{ Auth::user()->name }}
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>