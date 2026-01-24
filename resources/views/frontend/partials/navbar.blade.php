<nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            {{-- Logo --}}
            <div class="flex-shrink-0 flex items-center gap-2">
                <a href="{{ url('/') }}" class="flex items-center gap-2 group">
                    <img src="{{ asset('image/artikelku.svg') }}" alt="ArtikelKu Logo" class="h-20 w-auto transition transform group-hover:scale-105">
                </a>
            </div>

            {{-- Desktop Navigation --}}
            <div class="hidden md:flex items-center space-x-8">
                
                {{-- Search Bar (Minimalist) --}}
                <form action="{{ route('frontend.index') }}" method="GET" class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400 group-focus-within:text-indigo-500 transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="bg-gray-100 text-gray-900 text-sm rounded-full pl-10 pr-4 py-2 w-64 border-transparent focus:border-indigo-500 focus:bg-white focus:ring-0 transition-all duration-300 placeholder-gray-500"
                           placeholder="Search...">
                </form>

                {{-- Links --}}
                <div class="flex items-center space-x-6 text-sm font-semibold text-gray-600">
                    <a href="{{ url('/') }}" class="hover:text-indigo-600 transition-colors {{ request()->routeIs('frontend.index') && !request('category') ? 'text-indigo-600' : '' }}">
                        Home
                    </a>

                    {{-- Dropdown Kategori --}}
                    <div class="relative group">
                        <button class="flex items-center gap-1 hover:text-indigo-600 focus:outline-none transition-colors py-2">
                            Categories
                            <svg class="w-4 h-4 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        {{-- Dropdown Content --}}
                        <div class="absolute right-0 top-full pt-2 w-56 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 translate-y-2">
                            <div class="bg-white border border-gray-100 rounded-2xl shadow-xl overflow-hidden p-2">
                                <a href="{{ route('frontend.index') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 rounded-xl transition-colors font-medium">
                                    All Categories
                                </a>
                                <div class="h-px bg-gray-100 my-1"></div>
                                @foreach(\App\Models\Category::all() as $category)
                                    <a href="{{ route('frontend.index', ['category' => $category->slug]) }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 rounded-xl transition-colors">
                                        {{ $category->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Auth Buttons --}}
                <div class="flex items-center gap-3 pl-2 border-l border-gray-200">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="flex items-center gap-2 px-4 py-2 bg-gray-900 text-white text-sm font-semibold rounded-full hover:bg-gray-800 transition-all shadow-md hover:shadow-lg">
                            <span>Dashboard</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-indigo-600 transition-colors px-3 py-2">
                            Log In
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-full hover:bg-indigo-700 transition-all shadow-md hover:shadow-indigo-500/30">
                            Sign Up
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Mobile Menu Button (Hamburger) --}}
            <div class="md:hidden flex items-center">
                <button class="text-gray-600 hover:text-gray-900 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>
        </div>
    </div>
</nav>
