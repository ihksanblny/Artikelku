<x-app-layout>
    {{-- Header Removed --}}

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Page Header --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">My Articles</h2>
                    <p class="text-gray-500 mt-1">Manage your stories and publications.</p>
                </div>
                <a href="{{ route('articles.create') }}" class="inline-flex items-center px-6 py-3 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-xl shadow-lg shadow-gray-900/20 transition-all transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Create New Article
                </a>
            </div>

            {{-- Filter Bar --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-8">
                <form method="GET" action="{{ route('articles.index') }}" class="flex flex-col md:flex-row gap-4">
                    
                    {{-- Search --}}
                    <div class="flex-grow relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:border-gray-900 focus:ring-2 focus:ring-gray-900/20 outline-none transition-all text-gray-700 placeholder-gray-400">
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>

                    {{-- Category Filter (Custom Dropdown) --}}
                    <div x-data="{ 
                        open: false, 
                        selected: '{{ request('category') }}', 
                        label: '{{ $categories->firstWhere('id', request('category'))->name ?? 'All Categories' }}' 
                    }" class="relative w-full md:w-48">
                        <input type="hidden" name="category" :value="selected">
                        
                        <button type="button" @click="open = !open" @click.outside="open = false" 
                            class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-900 transition-all hover:border-gray-300">
                            <span x-text="label" class="truncate"></span>
                            <svg class="w-4 h-4 text-gray-500 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" 
                            class="absolute z-20 w-full mt-1 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto">
                            <div @click="selected = ''; label = 'All Categories'; open = false" class="px-4 py-2.5 hover:bg-gray-50 hover:text-gray-900 cursor-pointer transition-colors text-sm text-gray-700">All Categories</div>
                            @foreach($categories as $category)
                                <div @click="selected = '{{ $category->id }}'; label = '{{ $category->name }}'; open = false" class="px-4 py-2.5 hover:bg-gray-50 hover:text-gray-900 cursor-pointer transition-colors text-sm text-gray-700 {{ request('category') == $category->id ? 'bg-gray-100 text-gray-900 font-semibold' : '' }}">{{ $category->name }}</div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Status Filter (Custom Dropdown) --}}
                    <div x-data="{ 
                        open: false, 
                        selected: '{{ request('status') }}', 
                        label: '{{ request('status') === 'published' ? 'Published' : (request('status') === 'draft' ? 'Draft / Pending' : 'All Status') }}' 
                    }" class="relative w-full md:w-40">
                        <input type="hidden" name="status" :value="selected">
                        
                        <button type="button" @click="open = !open" @click.outside="open = false" 
                            class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-900 transition-all hover:border-gray-300">
                            <span x-text="label" class="truncate"></span>
                            <svg class="w-4 h-4 text-gray-500 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" 
                            class="absolute z-20 w-full mt-1 bg-white border border-gray-100 rounded-xl shadow-xl overflow-hidden">
                            <div @click="selected = ''; label = 'All Status'; open = false" class="px-4 py-2.5 hover:bg-gray-50 hover:text-gray-900 cursor-pointer transition-colors text-sm text-gray-700">All Status</div>
                            <div @click="selected = 'published'; label = 'Published'; open = false" class="px-4 py-2.5 hover:bg-gray-50 hover:text-gray-900 cursor-pointer transition-colors text-sm text-gray-700 {{ request('status') == 'published' ? 'bg-gray-100 text-gray-900 font-semibold' : '' }}">Published</div>
                            <div @click="selected = 'draft'; label = 'Draft / Pending'; open = false" class="px-4 py-2.5 hover:bg-gray-50 hover:text-gray-900 cursor-pointer transition-colors text-sm text-gray-700 {{ request('status') == 'draft' ? 'bg-gray-100 text-gray-900 font-semibold' : '' }}">Draft / Pending</div>
                        </div>
                    </div>

                    {{-- Author Filter (Admin Only - Custom Dropdown) --}}
                    @if(Auth::user()->role === 'admin' || Auth::user()->role === 'editor')
                        <div x-data="{ 
                            open: false, 
                            selected: '{{ request('author') }}', 
                            label: '{{ $authors->firstWhere('id', request('author'))->username ?? 'All Authors' }}' 
                        }" class="relative w-full md:w-48">
                            <input type="hidden" name="author" :value="selected">
                            
                            <button type="button" @click="open = !open" @click.outside="open = false" 
                                class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-900 transition-all hover:border-gray-300">
                                <span x-text="label" class="truncate"></span>
                                <svg class="w-4 h-4 text-gray-500 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>

                            <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" 
                                class="absolute z-20 w-full mt-1 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto">
                                <div @click="selected = ''; label = 'All Authors'; open = false" class="px-4 py-2.5 hover:bg-gray-50 hover:text-gray-900 cursor-pointer transition-colors text-sm text-gray-700">All Authors</div>
                                @foreach($authors as $author)
                                    <div @click="selected = '{{ $author->id }}'; label = '{{ $author->username }}'; open = false" class="px-4 py-2.5 hover:bg-gray-50 hover:text-gray-900 cursor-pointer transition-colors text-sm text-gray-700 {{ request('author') == $author->id ? 'bg-gray-100 text-gray-900 font-semibold' : '' }}">{{ $author->username }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <button type="submit" class="px-6 py-2.5 bg-gray-900 text-white font-bold rounded-xl hover:bg-gray-800 transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        Filter
                    </button>
                    
                    @if(request()->hasAny(['search', 'category', 'status', 'author']))
                        <a href="{{ route('articles.index') }}" class="px-4 py-2.5 text-gray-500 hover:text-red-600 font-medium transition-colors flex items-center justify-center">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            {{-- Results Count --}}
            @if(request()->hasAny(['search', 'category', 'status', 'author']))
                <p class="text-sm text-gray-500 mb-6">Found <strong>{{ $articles->total() }}</strong> result(s)</p>
            @endif

            @if ($articles->isEmpty())
                {{-- Empty State --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                    <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">No articles yet</h3>
                    <p class="text-gray-500 max-w-md mx-auto mb-8">You haven't written any articles yet. Share your thoughts and ideas with the world!</p>
                    <a href="{{ route('articles.create') }}" class="text-indigo-600 font-semibold hover:text-indigo-800">Start writing now &rarr;</a>
                </div>
            @else
                {{-- Articles Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($articles as $article)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300 flex flex-col h-full group">
                            {{-- Thumbnail --}}
                            <div class="relative h-48 bg-gray-100 overflow-hidden">
                                @if($article->thumbnail)
                                    <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-50">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                                
                                {{-- Status Badge --}}
                                <div class="absolute top-3 right-3">
                                    @if($article->published_at && $article->published_at <= now())
                                        <span class="px-2.5 py-1 bg-green-500/90 backdrop-blur text-white text-xs font-bold rounded-lg shadow-sm">
                                            Published
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 bg-yellow-500/90 backdrop-blur text-white text-xs font-bold rounded-lg shadow-sm">
                                            Draft
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Content --}}
                            <div class="p-6 flex flex-col flex-grow">
                                <div class="flex items-center gap-2 text-xs text-gray-500 mb-3 font-medium uppercase tracking-wide">
                                    <span class="text-indigo-600">{{ $article->category->name ?? 'Uncategorized' }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $article->created_at->format('M d, Y') }}</span>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 leading-snug">
                                    <a href="{{ route('articles.preview', $article->slug) }}" class="hover:text-indigo-600 transition-colors">
                                        {{ $article->title }}
                                    </a>
                                </h3>
                                
                                <p class="text-gray-500 text-sm line-clamp-3 mb-6 flex-grow">
                                    {{ $article->excerpt ?? Str::limit(strip_tags($article->content), 100) }}
                                </p>

                                {{-- Actions --}}
                                <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                                    <a href="{{ route('articles.preview', $article->slug) }}" class="text-sm font-semibold text-gray-600 hover:text-indigo-600 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        Preview
                                    </a>
                                    
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('articles.edit', $article->id) }}" class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        
                                        <form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this article?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if ($articles->hasPages())
                    <div class="mt-8">
                        {{ $articles->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>