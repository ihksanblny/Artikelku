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
                            {{-- Facebook --}}
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-[#1877F2] hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.791-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            {{-- Twitter --}}
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($article->title) }}" target="_blank" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-[#1DA1F2] hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            </a>
                            {{-- WhatsApp --}}
                            <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . request()->fullUrl()) }}" target="_blank" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-[#25D366] hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Related Articles --}}
                @if($relatedArticles->count() > 0)
                    <div class="mt-16">
                        <h3 class="text-2xl font-bold text-gray-900 mb-8">Related Articles</h3>
                        <div class="grid md:grid-cols-3 gap-8">
                            @foreach($relatedArticles as $related)
                                <div class="group">
                                    <a href="{{ route('articles.show', $related->slug) }}" class="block mb-4 overflow-hidden rounded-xl">
                                        @if($related->thumbnail)
                                            <img src="{{ asset('storage/' . $related->thumbnail) }}" alt="{{ $related->title }}" class="w-full aspect-video object-cover transition duration-500 group-hover:scale-110">
                                        @else
                                            <div class="w-full aspect-video bg-gray-100 flex items-center justify-center text-gray-400">
                                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        @endif
                                    </a>
                                    <div class="text-xs text-indigo-600 font-bold mb-2 uppercase tracking-wider">{{ $related->category->name ?? 'General' }}</div>
                                    <h4 class="text-lg font-bold text-gray-900 leading-snug group-hover:text-indigo-600 transition-colors">
                                        <a href="{{ route('articles.show', $related->slug) }}">{{ $related->title }}</a>
                                    </h4>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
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