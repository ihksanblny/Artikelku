<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Hero Section --}}
            <div class="relative bg-gray-900 rounded-3xl p-8 md:p-12 mb-10 overflow-hidden shadow-2xl">
                {{-- Background Pattern --}}
                <div class="absolute inset-0 opacity-20">
                    <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0 100 C 20 0 50 0 100 100 Z" fill="url(#grad1)" />
                        <defs>
                            <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" style="stop-color:white;stop-opacity:0.2" />
                                <stop offset="100%" style="stop-color:white;stop-opacity:0" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                
                <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div>
                        <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-4">
                            Hello, {{ explode(' ', Auth::user()->name)[0] }}! <span class="animate-pulse">✨</span>
                        </h1>
                        <p class="text-gray-400 text-lg max-w-xl leading-relaxed">
                            Welcome to your creative hub. You have <strong class="text-white">{{ $articlesCount }}</strong> published articles and <strong class="text-white">{{ $commentsCount }}</strong> interactions from readers.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('articles.create') }}" class="inline-flex justify-center items-center px-8 py-4 bg-white text-gray-900 font-bold rounded-2xl hover:bg-gray-50 transition-all transform hover:-translate-y-1 shadow-[0_10px_20px_-10px_rgba(255,255,255,0.3)]">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Create Article
                        </a>
                        <a href="{{ route('profile.edit') }}" class="inline-flex justify-center items-center px-8 py-4 bg-gray-800 text-white font-semibold rounded-2xl hover:bg-gray-700 transition-all border border-gray-700">
                            Profile
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- Left Column: Stats & Quick Actions --}}
                <div class="space-y-8">
                    {{-- Stats Cards --}}
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900 mb-6">Overview</h3>
                        <div class="space-y-6">
                            {{-- Stat Item --}}
                            <div class="flex items-center justify-between p-4 rounded-2xl bg-gray-50 hover:bg-gray-100 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center shadow-sm text-gray-900">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 font-medium">Total Articles</p>
                                        <p class="text-xl font-bold text-gray-900">{{ $articlesCount }}</p>
                                    </div>
                                </div>
                                <div class="text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </div>
                            </div>

                            {{-- Stat Item --}}
                            <div class="flex items-center justify-between p-4 rounded-2xl bg-gray-50 hover:bg-gray-100 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center shadow-sm text-gray-900">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 font-medium">Comments</p>
                                        <p class="text-xl font-bold text-gray-900">{{ $commentsCount }}</p>
                                    </div>
                                </div>
                                <div class="text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Account Status --}}
                    <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-3xl p-8 text-white shadow-lg relative overflow-hidden">
                        <div class="relative z-10">
                            <p class="text-gray-400 text-sm font-medium uppercase tracking-wider mb-2">Current Plan</p>
                            <h3 class="text-3xl font-bold mb-4 capitalize">{{ Auth::user()->role }}</h3>
                            <p class="text-gray-300 text-sm mb-6">You have {{ Auth::user()->role === 'admin' ? 'full access' : 'standard access' }} to the platform features.</p>
                            <div class="flex items-center gap-2 text-xs font-mono bg-black/30 w-fit px-3 py-1 rounded-lg">
                                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                                Active since {{ Auth::user()->created_at->format('M Y') }}
                            </div>
                        </div>
                        <div class="absolute right-0 bottom-0 opacity-10 transform translate-x-1/4 translate-y-1/4">
                            <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Recent Activity --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 h-full flex flex-col">
                        <div class="p-8 border-b border-gray-100 flex justify-between items-center">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Recent Articles</h3>
                                <p class="text-gray-500 text-sm mt-1">Your latest publications and drafts.</p>
                            </div>
                            <a href="{{ route('articles.index') }}" class="text-sm font-bold text-gray-900 hover:text-gray-600 underline decoration-2 decoration-gray-200 hover:decoration-gray-900 transition-all">View All</a>
                        </div>
                        
                        <div class="flex-grow overflow-x-auto">
                            @if($recentArticles->isEmpty())
                                <div class="flex flex-col items-center justify-center h-64 text-center p-8">
                                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                    </div>
                                    <h4 class="text-gray-900 font-bold mb-2">No articles yet</h4>
                                    <p class="text-gray-500 text-sm max-w-xs mx-auto mb-6">Start your writing journey today. Create your first article now!</p>
                                    <a href="{{ route('articles.create') }}" class="text-sm font-bold text-gray-900 hover:underline">Create Article &rarr;</a>
                                </div>
                            @else
                                <table class="w-full text-left">
                                    <thead class="bg-gray-50/50 text-gray-400 uppercase font-bold text-xs">
                                        <tr>
                                            <th class="px-8 py-5">Article Details</th>
                                            <th class="px-8 py-5">Status</th>
                                            <th class="px-8 py-5 text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @foreach($recentArticles as $article)
                                            <tr class="group hover:bg-gray-50/50 transition-colors">
                                                <td class="px-8 py-5">
                                                    <div class="flex items-center gap-4">
                                                        <div class="w-12 h-12 rounded-xl bg-gray-100 flex-shrink-0 overflow-hidden">
                                                            @if($article->thumbnail)
                                                                <img src="{{ asset('storage/' . $article->thumbnail) }}" class="w-full h-full object-cover">
                                                            @else
                                                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <h4 class="font-bold text-gray-900 group-hover:text-indigo-600 transition-colors line-clamp-1">{{ $article->title }}</h4>
                                                            <div class="flex items-center gap-2 text-xs text-gray-500 mt-1">
                                                                <span>{{ $article->category->name ?? 'Uncategorized' }}</span>
                                                                <span>&bull;</span>
                                                                <span>{{ $article->created_at->format('M d') }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-8 py-5">
                                                    @if($article->published_at && $article->published_at <= now())
                                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-bold">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Published
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-bold">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Draft
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="px-8 py-5 text-right">
                                                    <a href="{{ route('articles.edit', $article->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white border border-gray-200 text-gray-400 hover:text-gray-900 hover:border-gray-900 transition-all">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
