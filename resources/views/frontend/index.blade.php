@extends('frontend.layouts.app')

@section('content')
    <div class="bg-gray-50 min-h-screen pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
            
            {{-- Header & Search Section --}}
            <div class="flex flex-col lg:flex-row justify-between items-end lg:items-center mb-10 gap-6">
                <div class="max-w-2xl">
                    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">
                        Discover <span class="text-indigo-600">Insights</span> & <br> Creative Ideas.
                    </h1>
                    <p class="text-gray-500 mt-4 text-lg leading-relaxed">
                        Explore the latest news, tutorials, and trends from our community.
                    </p>
                </div>
                
                {{-- Modern Search Bar --}}
                <form action="{{ route('frontend.index') }}" method="GET" class="relative w-full lg:w-[400px] group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="block w-full pl-11 pr-4 py-3.5 rounded-2xl border-gray-200 shadow-sm bg-white text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-300"
                           placeholder="Search for articles, topics...">
                </form>
            </div>

            {{-- Category Pills --}}
            <div class="flex flex-wrap gap-3 mb-12 overflow-x-auto pb-4 scrollbar-hide">
                <a href="{{ route('frontend.index') }}" 
                   class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 border {{ !request('category') ? 'bg-gray-900 text-white border-gray-900 shadow-lg shadow-gray-900/20' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300 hover:bg-gray-50' }}">
                    All Stories
                </a>
                @foreach(\App\Models\Category::all() as $category)
                    <a href="{{ route('frontend.index', ['category' => $category->slug]) }}" 
                       class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 border {{ request('category') == $category->slug ? 'bg-indigo-600 text-white border-indigo-600 shadow-lg shadow-indigo-600/20' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300 hover:bg-gray-50' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            @if($articles->count() > 0)
                {{-- Hero Section (Only on Page 1) --}}
                @if($articles->currentPage() == 1)
                    @php $featured = $articles->first(); @endphp
                    <div class="relative w-full h-[500px] md:h-[600px] rounded-[2rem] overflow-hidden shadow-2xl mb-16 group cursor-pointer">
                        <a href="{{ route('articles.show', $featured->slug) }}" class="block w-full h-full">
                            {{-- Background Image --}}
                            @if($featured->thumbnail)
                                <img src="{{ asset('storage/' . $featured->thumbnail) }}" alt="{{ $featured->title }}" class="w-full h-full object-cover transition duration-1000 group-hover:scale-105">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-gray-800 to-gray-900"></div>
                            @endif
                            
                            {{-- Overlay Gradient --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent opacity-80 group-hover:opacity-90 transition-opacity duration-500"></div>

                            {{-- Content --}}
                            <div class="absolute bottom-0 left-0 p-8 md:p-16 w-full lg:w-3/4">
                                <div class="flex items-center gap-3 mb-6 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-500 delay-100">
                                    <span class="px-4 py-1.5 bg-indigo-600 text-white text-xs font-bold uppercase tracking-wider rounded-full shadow-lg">
                                        {{ $featured->category->name ?? 'Featured' }}
                                    </span>
                                    <span class="text-gray-300 text-sm font-medium border-l border-gray-500 pl-3">
                                        {{ \Carbon\Carbon::parse($featured->published_at)->format('F d, Y') }}
                                    </span>
                                </div>
                                
                                <h2 class="text-3xl md:text-5xl lg:text-6xl font-bold text-white mb-4 leading-tight drop-shadow-sm">
                                    {{ $featured->title }}
                                </h2>

                                {{-- Author Name Below Title --}}
                                <div class="text-white/80 text-lg font-medium mb-6 flex items-center gap-2">
                                    <span>Written by</span>
                                    <span class="text-white font-bold border-b-2 border-indigo-500 pb-0.5">{{ $featured->user->username }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                    {{-- Main Content (Latest Articles) --}}
                    <div class="lg:col-span-8">
                        <div class="flex items-center justify-between mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                                <span class="w-2 h-8 bg-indigo-600 rounded-full"></span>
                                Latest Stories
                            </h2>
                        </div>

                        <div class="grid md:grid-cols-2 gap-8">
                            @foreach($articles as $index => $article)
                                {{-- Skip first item on page 1 because it's already shown in Hero --}}
                                @if($articles->currentPage() == 1 && $index == 0) @continue @endif

                                <article class="group flex flex-col h-full bg-white p-4 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                                    {{-- Image Container --}}
                                    <div class="relative aspect-[4/3] rounded-xl overflow-hidden mb-5">
                                        <a href="{{ route('articles.show', $article->slug) }}">
                                            @if($article->thumbnail)
                                                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                                            @else
                                                <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400">
                                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            @endif
                                        </a>
                                        <div class="absolute top-3 left-3">
                                            <span class="px-2.5 py-1 bg-white/95 backdrop-blur text-gray-900 text-xs font-bold rounded-lg shadow-sm">
                                                {{ $article->category->name ?? 'General' }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Content --}}
                                    <div class="flex flex-col flex-grow">
                                        <div class="flex items-center gap-2 text-xs text-gray-500 mb-3 font-medium">
                                            <span>{{ \Carbon\Carbon::parse($article->published_at)->format('M d, Y') }}</span>
                                            <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                            <span>{{ $article->user->username }}</span>
                                        </div>

                                        <h3 class="text-lg font-bold text-gray-900 mb-3 leading-snug group-hover:text-indigo-600 transition-colors duration-300 line-clamp-2">
                                            <a href="{{ route('articles.show', $article->slug) }}">
                                                {{ $article->title }}
                                            </a>
                                        </h3>
                                        
                                        <p class="text-gray-500 text-sm leading-relaxed line-clamp-3 mb-4">
                                            {{ $article->excerpt ?? Str::limit(strip_tags($article->content), 100) }}
                                        </p>
                                        
                                        <div class="mt-auto pt-4 border-t border-gray-50">
                                            <a href="{{ route('articles.show', $article->slug) }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition-colors group/link">
                                                Read More
                                                <svg class="w-4 h-4 ml-1 transform group-hover/link:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="mt-12">
                            {{ $articles->links() }}
                        </div>
                    </div>

                    {{-- Sidebar --}}
                    <div class="lg:col-span-4 space-y-10">
                        
                        {{-- Top Writers --}}
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                Top Writers
                            </h3>
                            <div class="space-y-5">
                                @foreach($topWriters as $writer)
                                    <div class="flex items-center gap-4 group cursor-pointer">
                                        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 font-bold group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                            {{ strtoupper(substr($writer->username, 0, 1)) }}
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $writer->username }}</h4>
                                            <p class="text-xs text-gray-500">{{ $writer->articles_count }} Articles</p>
                                        </div>
                                        <button class="ml-auto text-xs font-semibold text-indigo-600 border border-indigo-100 px-3 py-1 rounded-full hover:bg-indigo-600 hover:text-white transition-all">
                                            Follow
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Trending Topics --}}
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path></svg>
                                Trending Topics
                            </h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($trendingTopics as $topic)
                                    <a href="{{ route('frontend.index', ['category' => $topic->slug]) }}" class="px-3 py-1.5 bg-gray-50 text-gray-600 text-xs font-semibold rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                                        #{{ strtolower($topic->name) }}
                                        <span class="text-gray-400 ml-1">({{ $topic->articles_count }})</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        {{-- Newsletter Box --}}
                        <div class="bg-indigo-600 rounded-2xl p-6 text-center text-white relative overflow-hidden">
                            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-10 rounded-full blur-2xl"></div>
                            <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-24 h-24 bg-white opacity-10 rounded-full blur-2xl"></div>
                            
                            <h3 class="text-xl font-bold mb-2 relative z-10">Weekly Newsletter</h3>
                            <p class="text-indigo-100 text-sm mb-6 relative z-10">Get the latest articles delivered right to your inbox.</p>
                            
                            <form class="relative z-10 space-y-3">
                                <input type="email" placeholder="Your email address" class="w-full px-4 py-2.5 rounded-xl text-gray-900 text-sm focus:ring-2 focus:ring-white/50 border-none">
                                <button type="button" class="w-full py-2.5 bg-gray-900 text-white text-sm font-bold rounded-xl hover:bg-gray-800 transition shadow-lg">
                                    Subscribe Now
                                </button>
                            </form>
                        </div>

                    </div>
                </div>

            @else
                <div class="flex flex-col items-center justify-center py-24 text-center">
                    <div class="bg-indigo-50 w-24 h-24 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">No articles found</h3>
                    <p class="text-gray-500 max-w-md mx-auto mb-8">We couldn't find any articles matching your search. Try different keywords or browse all categories.</p>
                    <a href="{{ route('frontend.index') }}" class="px-8 py-3 bg-indigo-600 text-white rounded-full font-semibold hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20">
                        View All Articles
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection