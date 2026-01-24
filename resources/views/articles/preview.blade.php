<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Preview Article') }}: {{ $article->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Judul Utama Artikel --}}
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $article->title }}</h1>

                    {{-- Gambar Thumbnail --}}
                    @if ($article->thumbnail)
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="Thumbnail"
                             class="w-full h-auto max-h-80 object-cover rounded-lg mb-4">
                    @endif

                    {{-- Kutipan/Excerpt --}}
                    @if ($article->excerpt)
                        <p class="text-lg italic text-gray-600 border-l-4 border-gray-200 pl-4 mb-6">
                            "{{ $article->excerpt }}"
                        </p>
                    @endif

                    {{-- Blok Metadata (Tanggal, Kategori, Penulis) --}}
                    {{-- Digabungkan dalam satu div untuk mengatur jarak secara konsisten --}}
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-600 mb-6">
                        <span>
                            Published: <strong>{{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->format('d M Y') : 'Draft' }}</strong>
                        </span>
                        <span class="text-gray-300">|</span>
                        <span>
                            Category: <strong>{{ $article->category->name ?? 'Uncategorized' }}</strong>
                        </span>
                        <span class="text-gray-300">|</span>
                        <span>
                            Author: <strong>{{ $article->user->username }}</strong>
                        </span>
                    </div>

                    {{-- Konten Artikel Utama --}}
                    {{-- Ditambahkan 'break-words' untuk memaksa teks panjang pindah baris --}}
                    <div class="text-base text-gray-800 leading-relaxed mb-8" style="word-wrap: break-word; white-space: pre-line;">
                        {!! nl2br(e($article->content)) !!}
                    </div>
                    
                    {{-- Bagian Komentar --}}
                    <div class="mt-12 border-t pt-8">
                        <h3 class="text-2xl font-bold mb-6">Komentar ({{ $article->comments->count() }})</h3>

                        {{-- Form Komentar --}}
                        @auth
                            <form action="{{ route('comments.store', $article->id) }}" method="POST" class="mb-8">
                                @csrf
                                <div class="mb-4">
                                    <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Tulis Komentar</label>
                                    <textarea name="content" id="content" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Apa pendapatmu tentang artikel ini?" required></textarea>
                                </div>
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                                    Kirim Komentar
                                </button>
                            </form>
                        @else
                            <div class="bg-gray-50 p-4 rounded-lg mb-8 text-center">
                                <p class="text-gray-600">Silakan <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-semibold">Login</a> untuk menulis komentar.</p>
                            </div>
                        @endauth

                        {{-- Daftar Komentar --}}
                        <div class="space-y-6">
                            @forelse($article->comments()->latest()->get() as $comment)
                                <div class="flex space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold">
                                            {{ strtoupper(substr($comment->name, 0, 1)) }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <h4 class="font-bold text-gray-900">{{ $comment->name }}</h4>
                                            <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-gray-700 mt-1">{{ $comment->content }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 italic">Belum ada komentar. Jadilah yang pertama!</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Link Kembali --}}
                    <div class="mt-8">
                        <a href="{{ route('articles.index') }}"
                           class="inline-flex items-center text-indigo-600 hover:text-indigo-800 hover:underline text-sm font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Back to My Articles
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>