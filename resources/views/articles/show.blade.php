@extends('frontend.layouts.app')

@section('content')
    {{-- Hero Header --}}
    <div class="relative bg-gray-900 text-white -mt-6 mb-12 py-20">
        <div class="absolute inset-0 overflow-hidden">
            @if($article->thumbnail)
                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover opacity-20 blur-sm scale-105">
            @else
                <div class="w-full h-full bg-gradient-to-br from-gray-800 to-gray-900 opacity-50"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent"></div>
        </div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/20 border border-indigo-500/30 text-indigo-300 text-xs font-bold uppercase tracking-wider mb-6">
                {{ $article->category->name ?? 'General' }}
            </div>
            
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-6 drop-shadow-lg">
                {{ $article->title }}
            </h1>

            <div class="flex items-center justify-center gap-6 text-gray-300 text-sm font-medium">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-xs font-bold text-white ring-2 ring-gray-900">
                        {{ strtoupper(substr($article->user->username, 0, 1)) }}
                    </div>
                    <span>{{ $article->user->username }}</span>
                </div>
                <span class="w-1 h-1 rounded-full bg-gray-500"></span>
                <time datetime="{{ $article->published_at }}">
                    {{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->format('F d, Y') : 'Draft' }}
                </time>
                <span class="w-1 h-1 rounded-full bg-gray-500"></span>
                <span>{{ ceil(str_word_count(strip_tags($article->content)) / 200) }} min read</span>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden -mt-20 relative z-10 border border-gray-100">
            
            {{-- Main Image --}}
            @if($article->thumbnail)
                <div class="w-full h-[400px] md:h-[500px] overflow-hidden">
                    <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                </div>
            @endif

            <div class="p-8 md:p-12 lg:p-16">
                {{-- Excerpt --}}
                @if ($article->excerpt)
                    <div class="text-xl md:text-2xl font-serif italic text-gray-600 border-l-4 border-indigo-500 pl-6 mb-10 leading-relaxed">
                        "{{ $article->excerpt }}"
                    </div>
                @endif

                {{-- Content --}}
                <article class="prose prose-lg prose-indigo max-w-none text-gray-700 leading-loose">
                    {!! nl2br(e($article->content)) !!}
                </article>

                {{-- Share & Tags --}}
                <div class="mt-12 pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 font-medium text-sm">Share this article:</span>
                        <div class="flex gap-2">
                            <button class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-[#1877F2] hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.791-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </button>
                            <button class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-[#1DA1F2] hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Comments Section --}}
            <div class="bg-gray-50 p-8 md:p-12 border-t border-gray-100">
                <h3 class="text-2xl font-bold text-gray-900 mb-8 flex items-center gap-2">
                    Comments 
                    <span class="px-2 py-1 bg-gray-200 text-gray-600 text-sm rounded-full">{{ $article->comments->count() }}</span>
                </h3>

                @auth
                    <form action="{{ route('comments.store', $article->id) }}" method="POST" class="mb-12 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        @csrf
                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            </div>
                            <div class="flex-grow">
                                <textarea name="content" rows="3" class="w-full border-0 bg-gray-50 rounded-xl p-4 focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all placeholder-gray-400" placeholder="What are your thoughts?" required></textarea>
                                <div class="flex justify-end mt-3">
                                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-full hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20">
                                        Post Comment
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="bg-indigo-50 rounded-xl p-8 text-center mb-12 border border-indigo-100">
                        <h4 class="text-lg font-semibold text-indigo-900 mb-2">Join the conversation</h4>
                        <p class="text-indigo-600 mb-6">Please log in to share your thoughts and interact with others.</p>
                        <a href="{{ route('login') }}" class="inline-block px-8 py-3 bg-indigo-600 text-white font-semibold rounded-full hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20">
                            Log In to Comment
                        </a>
                    </div>
                @endauth

                <div class="space-y-8">
                    @forelse($article->comments()->latest()->get() as $comment)
                        <div class="flex gap-4 group">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-md">
                                    {{ strtoupper(substr($comment->name, 0, 1)) }}
                                </div>
                            </div>
                            <div class="flex-grow">
                                <div class="bg-white p-5 rounded-2xl rounded-tl-none shadow-sm border border-gray-100">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-bold text-gray-900">{{ $comment->name }}</h4>
                                        <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-gray-700 leading-relaxed">{{ $comment->content }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </div>
                            <p class="text-gray-500">No comments yet. Be the first to share your thoughts!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection