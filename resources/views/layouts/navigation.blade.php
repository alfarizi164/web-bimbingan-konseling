<nav x-data="{ open: false }" class="bg-blue-900 border-b-4 border-orange-500 shadow-lg">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo Area -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                        
                        {{-- LOGO ULBI (GAMBAR ASLI) --}}
                        {{-- Pastikan file ada di: public/images/logo_ulbi.png --}}
                        <img src="{{ asset('images/logo_ulbi.png') }}" 
                             alt="Logo ULBI" 
                             class="w-10 h-auto drop-shadow-md transition transform group-hover:scale-110 duration-300"
                             onerror="this.style.display='none'; document.getElementById('nav-fallback-logo').style.display='flex';">
                        
                        {{-- Fallback Logo (Cadangan jika gambar tidak terbaca) --}}
                        <div id="nav-fallback-logo" class="w-9 h-9 bg-orange-500 rounded-lg items-center justify-center text-white font-extrabold shadow-md group-hover:bg-orange-600 transition" style="display: none;">
                            U
                        </div>

                        <div class="flex flex-col">
                            {{-- UPDATE: Teks Berubah --}}
                            <span class="text-white font-bold text-lg leading-tight tracking-wide group-hover:text-orange-200 transition">BIMBINGAN KONSELING</span>
                            <span class="text-blue-300 text-[10px] font-medium tracking-wider uppercase">Universitas Logistik & Bisnis Internasional</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    @php
                        $baseClass = 'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none';
                        $activeClass = 'border-orange-500 text-white font-bold';
                        $inactiveClass = 'border-transparent text-gray-300 hover:text-orange-400 hover:border-orange-400 focus:text-white focus:border-gray-300';
                    @endphp

                    <!-- 1. DASHBOARD -->
                    <a href="{{ route('dashboard') }}" class="{{ $baseClass }} {{ request()->routeIs('dashboard') ? $activeClass : $inactiveClass }}">
                        {{ __('Dashboard') }}
                    </a>

                    <!-- 2. BIMBINGAN -->
                    <a href="{{ route('bimbingan.index') }}" class="{{ $baseClass }} {{ request()->routeIs('bimbingan.*') ? $activeClass : $inactiveClass }}">
                        {{ __('Bimbingan') }}
                    </a>
                    
                    <!-- 3. PRESTASI -->
                    <a href="{{ route('prestasi.index') }}" class="{{ $baseClass }} {{ request()->routeIs('prestasi.*') ? $activeClass : $inactiveClass }}">
                        {{ __('Prestasi') }}
                    </a>

                    <!-- 4. KONSULTASI (Hanya Dosen & Mhs) -->
                    @if(in_array(Auth::user()->role, ['dosen', 'mahasiswa']))
                    <a href="{{ route('chat.index') }}" class="{{ $baseClass }} {{ request()->routeIs('chat.*') ? $activeClass : $inactiveClass }}">
                        {{ __('Konsultasi') }}
                    </a>
                    @endif

                    <!-- 5. ADMIN PANEL (Khusus Admin) -->
                    @if(Auth::user()->role == 'admin')
                    <a href="{{ route('users.index') }}" class="{{ $baseClass }} {{ request()->routeIs('users.*') ? $activeClass : $inactiveClass }} text-orange-400 font-bold hover:text-white">
                        {{ __('Kelola User') }}
                    </a>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown (User Menu) -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-blue-700 text-sm leading-4 font-medium rounded-md text-white bg-blue-800 hover:bg-blue-700 hover:border-orange-500 focus:outline-none transition ease-in-out duration-150 shadow-sm">
                            <div class="font-semibold">{{ Auth::user()->name }}</div>
                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4 text-orange-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- Role Badge -->
                        <div class="px-4 py-2 text-xs text-gray-500 border-b bg-gray-50">
                            Role: <span class="font-bold text-blue-900 uppercase">{{ Auth::user()->role }}</span>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600 font-medium">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (Mobile Menu Button) -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-orange-500 hover:text-white hover:bg-blue-800 focus:outline-none focus:bg-blue-800 focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-blue-800 border-t border-blue-700">
        <div class="pt-2 pb-3 space-y-1">
            {{-- Mobile Links --}}
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:bg-blue-700 hover:text-orange-400 focus:text-orange-400 focus:bg-blue-900 focus:border-orange-500">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('bimbingan.index')" :active="request()->routeIs('bimbingan.*')" class="text-white hover:bg-blue-700 hover:text-orange-400 focus:text-orange-400 focus:bg-blue-900 focus:border-orange-500">
                {{ __('Bimbingan') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('prestasi.index')" :active="request()->routeIs('prestasi.*')" class="text-white hover:bg-blue-700 hover:text-orange-400 focus:text-orange-400 focus:bg-blue-900 focus:border-orange-500">
                {{ __('Prestasi') }}
            </x-responsive-nav-link>

            @if(in_array(Auth::user()->role, ['dosen', 'mahasiswa']))
            <x-responsive-nav-link :href="route('chat.index')" :active="request()->routeIs('chat.*')" class="text-white hover:bg-blue-700 hover:text-orange-400 focus:text-orange-400 focus:bg-blue-900 focus:border-orange-500">
                {{ __('Konsultasi') }}
            </x-responsive-nav-link>
            @endif

            @if(Auth::user()->role == 'admin')
            <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="text-orange-400 font-bold hover:bg-blue-700 hover:text-white focus:text-orange-400 focus:bg-blue-900 focus:border-orange-500">
                {{ __('Kelola User') }}
            </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-blue-700 bg-blue-900 shadow-inner">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-300">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-gray-300 hover:text-white hover:bg-blue-800">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-400 hover:text-red-300 hover:bg-blue-800">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>