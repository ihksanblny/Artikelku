<div x-data="{ sidebarOpen: false }">
    
    {{-- Mobile Header & Hamburger --}}
    <div class="md:hidden flex items-center justify-between bg-white border-b border-gray-200 px-4 py-3 sticky top-0 z-30">
        <div class="flex items-center gap-2">
            <img src="{{ asset('image/artikelku.svg') }}" class="h-8 w-auto">
            <span class="font-bold text-gray-900 text-lg">ArtikelKu</span>
        </div>
        <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-900 focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
    </div>

    {{-- Sidebar Backdrop (Mobile) --}}
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/80 z-40 md:hidden"></div>

    {{-- Sidebar --}}
    <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-80 transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-auto md:flex md:flex-col md:sticky md:top-0 md:h-screen">
        
        {{-- Floating Card Container --}}
        <div class="flex flex-col h-[calc(100vh-2rem)] m-4 bg-[#0B0F19] text-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-gray-800/50 relative shrink-0">
            
            {{-- Logo Area --}}
            <div class="flex items-center gap-4 px-8 py-10">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shrink-0">
                    <img src="{{ asset('image/artikelku.svg') }}" class="h-6 w-auto">
                </div>
                <span class="text-2xl font-bold tracking-tight font-sans">ArtikelKu</span>
            </div>

            {{-- Navigation Menu --}}
            <nav class="flex-1 px-6 space-y-3 overflow-y-auto no-scrollbar">
                
                {{-- Dashboard Link --}}
                @php
                    $isAdminDashboard = Auth::user()->role === 'admin' && request()->routeIs('admin.dashboard');
                    $isUserDashboard = Auth::user()->role !== 'admin' && request()->routeIs('dashboard');
                    $isActiveDashboard = $isAdminDashboard || $isUserDashboard;
                    $dashboardRoute = Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard');
                @endphp

                <a href="{{ $dashboardRoute }}" class="flex items-center gap-4 px-6 py-4 rounded-[1.5rem] transition-all group {{ $isActiveDashboard ? 'bg-[#D4F268] text-gray-900 shadow-lg shadow-[#D4F268]/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-6 h-6 {{ $isActiveDashboard ? 'text-gray-900' : 'text-gray-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="font-bold text-base">Dashboard</span>
                </a>

                {{-- My Articles Link --}}
                <a href="{{ route('articles.index') }}" class="flex items-center gap-4 px-6 py-4 rounded-[1.5rem] transition-all group {{ request()->routeIs('articles.*') ? 'bg-[#D4F268] text-gray-900 shadow-lg shadow-[#D4F268]/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-6 h-6 {{ request()->routeIs('articles.*') ? 'text-gray-900' : 'text-gray-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    <span class="font-bold text-base">My Articles</span>
                </a>

                {{-- Admin Users Link --}}
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-4 px-6 py-4 rounded-[1.5rem] transition-all group {{ request()->routeIs('admin.users.*') ? 'bg-[#D4F268] text-gray-900 shadow-lg shadow-[#D4F268]/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="w-6 h-6 {{ request()->routeIs('admin.users.*') ? 'text-gray-900' : 'text-gray-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span class="font-bold text-base">Users</span>
                    </a>
                @endif

                <div class="pt-6 mt-2">
                    <p class="px-6 text-xs font-bold text-gray-500 uppercase tracking-widest mb-4">Platform</p>
                    <a href="{{ route('frontend.index') }}" class="flex items-center gap-4 px-6 py-4 rounded-[1.5rem] text-gray-400 hover:bg-white/5 hover:text-white transition-all group">
                        <svg class="w-6 h-6 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span class="font-bold text-base">Homepage</span>
                    </a>
                </div>

            </nav>

            {{-- User Profile (Bottom) --}}
            <div class="p-6 mt-auto">
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center gap-4 w-full p-3 rounded-[1.25rem] bg-white/5 hover:bg-white/10 transition-colors text-left border border-white/5">
                        <div class="w-10 h-10 rounded-full bg-[#D4F268] flex items-center justify-center overflow-hidden shrink-0 text-gray-900 font-bold">
                            @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-400 truncate capitalize">{{ Auth::user()->role }}</p>
                        </div>
                        <svg class="w-5 h-5 text-gray-500" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    {{-- Dropdown Menu --}}
                    <div x-show="open" @click.outside="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="transform opacity-0 scale-95 translate-y-2" x-transition:enter-end="transform opacity-100 scale-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="transform opacity-100 scale-100 translate-y-0" x-transition:leave-end="transform opacity-0 scale-95 translate-y-2" class="absolute bottom-full left-0 w-full mb-3 bg-[#1A1E29] border border-gray-700 rounded-2xl shadow-2xl overflow-hidden z-50">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-5 py-3.5 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Profile Settings
                        </a>
                        <div class="h-px bg-gray-700/50 mx-4"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 px-5 py-3.5 text-sm font-medium text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-colors text-left">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>