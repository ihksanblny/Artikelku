<nav class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 py-8 flex justify-between items-center">
        <div class="relative flex items-center">
            <a href="{{ url('/') }}" class="absolute top-1/2 -translate-y-1/2">
                <img src="{{ asset('image/artikelku.svg') }}" alt="ArtikelKu Logo" class="h-24 w-auto max-w-none">
            </a>
        </div>

        <div class="flex items-center space-x-6">
            {{-- Search Bar --}}
            <form action="{{ route('frontend.index') }}" method="GET" class="hidden md:flex items-center">
                <input type="text" name="search" placeholder="Cari artikel..." value="{{ request('search') }}" 
                       class="border border-gray-300 rounded-l-md px-3 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded-r-md text-sm hover:bg-blue-700">
                    Cari
                </button>
            </form>

            <div class="space-x-6 text-sm font-medium">
                <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-600">Beranda</a>
                {{-- Dropdown Kategori (Sederhana) --}}
                <div class="relative inline-block text-left group">
                    <button class="text-gray-700 hover:text-blue-600 focus:outline-none">
                        Kategori
                    </button>
                    <div class="absolute right-0 top-full pt-2 w-48 hidden group-hover:block z-50">
                        <div class="bg-white border border-gray-200 rounded-md shadow-lg">
                        <div class="py-1">
                            <a href="{{ route('frontend.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Semua Kategori</a>
                            @foreach(\App\Models\Category::all() as $category)
                                <a href="{{ route('frontend.index', ['category' => $category->slug]) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                            </div>
                    </div>
                    </div>
                </div>

                @auth
                    <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700">Login</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
