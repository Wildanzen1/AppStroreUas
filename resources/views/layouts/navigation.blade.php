
<nav x-data="{ open: false, profileOpen: false }"
     class="sticky top-0 z-50 bg-white/90 backdrop-blur-xl border-b border-slate-200 shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center h-20">

            {{-- LOGO --}}
            <div class="flex items-center gap-10">

                <a href="{{ route('applications.index') }}"
                   class="flex items-center gap-3 group">

                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 flex items-center justify-center text-white font-black text-xl shadow-lg shadow-indigo-200 group-hover:scale-105 transition">
                        A
                    </div>

                    <div>
                        <span class="block text-xl font-extrabold tracking-tight text-slate-900">
                            App<span class="text-indigo-600">Store</span>
                        </span>

                        <span class="block text-[10px] font-semibold tracking-[0.18em] text-slate-400 uppercase">
                            Application Marketplace
                        </span>
                    </div>

                </a>


                {{-- DESKTOP MENU --}}
                <div class="hidden md:flex items-center gap-2">

                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2.5 rounded-xl text-sm font-semibold transition
                       {{ request()->routeIs('dashboard')
                            ? 'bg-indigo-50 text-indigo-700'
                            : 'text-slate-500 hover:bg-slate-50 hover:text-indigo-600' }}">

                        Dashboard
                    </a>

                    <a href="{{ route('applications.index') }}"
                       class="px-4 py-2.5 rounded-xl text-sm font-semibold transition
                       {{ request()->routeIs('applications.*')
                            ? 'bg-indigo-50 text-indigo-700'
                            : 'text-slate-500 hover:bg-slate-50 hover:text-indigo-600' }}">

                        Marketplace
                    </a>

                </div>

            </div>


            {{-- RIGHT MENU --}}
            <div class="hidden md:flex items-center gap-4">

                @auth

                    {{-- USER PROFILE --}}
                    <div class="relative">

                        <button @click="profileOpen = !profileOpen"
                                @click.outside="profileOpen = false"
                                class="flex items-center gap-3 p-2 pr-3 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition">

                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white font-bold shadow-sm">
                                {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                            </div>

                            <div class="text-left">
                                <p class="text-sm font-bold text-slate-800">
                                    {{ Auth::user()->name }}
                                </p>

                                <p class="text-xs text-slate-400">
                                    Account
                                </p>
                            </div>

                            <svg class="w-4 h-4 text-slate-400 transition"
                                 :class="profileOpen ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="m6 9 6 6 6-6"/>
                            </svg>

                        </button>


                        {{-- DROPDOWN --}}
                        <div x-show="profileOpen"
                             x-cloak
                             x-transition
                             class="absolute right-0 mt-3 w-64 bg-white border border-slate-200 rounded-2xl shadow-xl shadow-slate-200/50 overflow-hidden">

                            <div class="p-4 bg-slate-50 border-b border-slate-100">

                                <p class="font-bold text-slate-900">
                                    {{ Auth::user()->name }}
                                </p>

                                <p class="text-xs text-slate-500 mt-1">
                                    {{ Auth::user()->email }}
                                </p>

                            </div>

                            <div class="p-2">

                                @if(Route::has('profile.edit'))
                                    <a href="{{ route('profile.edit') }}"
                                       class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 transition">

                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                             stroke-width="1.8" viewBox="0 0 24 24">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M5 21v-2a7 7 0 0114 0v2"/>
                                        </svg>

                                        Pengaturan Profil
                                    </a>
                                @endif

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button type="submit"
                                            class="w-full flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium text-slate-600 hover:bg-red-50 hover:text-red-600 transition">

                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                             stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/>
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="m10 17 5-5-5-5m5 5H3"/>
                                        </svg>

                                        Keluar
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @else

                    <a href="{{ route('login') }}"
                       class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-100 transition">
                        Masuk
                    </a>

                    @if(Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-lg shadow-indigo-200 transition">
                            Daftar
                        </a>
                    @endif

                @endauth

            </div>


            {{-- MOBILE HAMBURGER --}}
            <button @click="open = !open"
                    class="md:hidden p-2.5 rounded-xl text-slate-600 hover:bg-slate-100 transition">

                <svg x-show="!open" class="w-6 h-6" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <svg x-show="open" x-cloak class="w-6 h-6" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/>
                </svg>

            </button>

        </div>

    </div>


    {{-- MOBILE MENU --}}
    <div x-show="open"
         x-cloak
         x-transition
         class="md:hidden border-t border-slate-100 bg-white">

        <div class="px-4 py-4 space-y-2">

            <a href="{{ route('dashboard') }}"
               class="block px-4 py-3 rounded-xl text-sm font-semibold
               {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50' }}">
                Dashboard
            </a>

            <a href="{{ route('applications.index') }}"
               class="block px-4 py-3 rounded-xl text-sm font-semibold
               {{ request()->routeIs('applications.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50' }}">
                Marketplace
            </a>

            @auth

                <div class="border-t border-slate-100 pt-4 mt-4">

                    <div class="flex items-center gap-3 px-3 mb-4">

                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white font-bold">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </div>

                        <div>
                            <p class="font-bold text-sm text-slate-800">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-xs text-slate-400">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                    </div>

                    @if(Route::has('profile.edit'))
                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-3 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            Pengaturan Profil
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="w-full text-left px-4 py-3 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                            Keluar
                        </button>

                    </form>

                </div>

            @else

                <div class="border-t border-slate-100 pt-4 flex gap-2">

                    <a href="{{ route('login') }}"
                       class="flex-1 text-center py-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-600">
                        Masuk
                    </a>

                    @if(Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="flex-1 text-center py-3 rounded-xl bg-indigo-600 text-white text-sm font-bold">
                            Daftar
                        </a>
                    @endif

                </div>

            @endauth

        </div>

    </div>

</nav>
