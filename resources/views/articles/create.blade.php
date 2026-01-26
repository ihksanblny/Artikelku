<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Create New Article</h2>
                    <p class="text-gray-500 mt-1">Share your thoughts and stories with the world.</p>
                </div>
                <a href="{{ route('articles.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-all shadow-sm hover:shadow-md">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Articles
                </a>
            </div>

            <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Left Column: Main Content -->
                    <div class="lg:col-span-2 space-y-8">
                        
                        <!-- Title Card -->
                        <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-gray-100">
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-bold text-gray-900 mb-2">Article Title</label>
                                    <input type="text" name="title" value="{{ old('title') }}" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-xl text-gray-900 font-medium placeholder-gray-400 focus:bg-white focus:border-gray-900 focus:ring-0 transition-all" placeholder="Enter a catchy title..." required autofocus>
                                    <x-input-error class="mt-2" :messages="$errors->get('title')" />
                                </div>
                            </div>
                        </div>

                        <!-- Content Card -->
                        <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-gray-100">
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-bold text-gray-900 mb-2">Excerpt</label>
                                    <p class="text-xs text-gray-500 mb-3">A short summary displayed on the card.</p>
                                    <textarea name="excerpt" rows="3" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-xl text-gray-900 font-medium placeholder-gray-400 focus:bg-white focus:border-gray-900 focus:ring-0 transition-all resize-none" placeholder="Write a brief summary...">{{ old('excerpt') }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('excerpt')" />
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-900 mb-2">Full Content</label>
                                    <textarea name="content" rows="15" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-xl text-gray-900 font-medium placeholder-gray-400 focus:bg-white focus:border-gray-900 focus:ring-0 transition-all leading-relaxed" placeholder="Start writing your amazing story here..." required>{{ old('content') }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('content')" />
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column: Settings & Meta -->
                    <div class="space-y-8">
                        
                        <!-- Publish Action -->
                        <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-gray-100">
                            <h3 class="font-bold text-gray-900 mb-4 text-lg">Publishing</h3>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-bold text-gray-900 mb-2">Publish Date (Optional)</label>
                                <input type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="w-full px-5 py-3 bg-gray-50 border-transparent rounded-xl text-gray-900 font-medium focus:bg-white focus:border-gray-900 focus:ring-0 transition-all">
                                <p class="text-xs text-gray-400 mt-2">Leave blank to save as Draft.</p>
                            </div>

                            <button type="submit" class="w-full py-4 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-xl shadow-lg shadow-gray-900/20 transition-all transform hover:-translate-y-0.5">
                                Publish Article
                            </button>
                        </div>

                        <!-- Category -->
                        <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-gray-100">
                            <label class="block text-sm font-bold text-gray-900 mb-3">Category</label>
                            
                            <div x-data="{ 
                                open: false, 
                                selected: '{{ old('category_id') }}', 
                                label: '{{ $categories->firstWhere('id', old('category_id'))->name ?? '-- Select Category --' }}' 
                            }" class="relative">
                                <input type="hidden" name="category_id" :value="selected">
                                
                                <button type="button" @click="open = !open" @click.outside="open = false" 
                                    class="w-full flex items-center justify-between px-5 py-4 bg-gray-50 border border-transparent rounded-xl text-gray-900 font-medium focus:bg-white focus:border-gray-900 focus:ring-0 transition-all cursor-pointer text-left hover:bg-gray-100">
                                    <span x-text="label" :class="{'text-gray-400': !selected, 'text-gray-900': selected}"></span>
                                    <svg class="w-5 h-5 text-gray-500 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>

                                <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" 
                                    class="absolute z-20 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto">
                                    <div @click="selected = ''; label = '-- Select Category --'; open = false" class="px-5 py-3 hover:bg-gray-50 cursor-pointer text-gray-400 transition-colors text-sm">-- Select Category --</div>
                                    @foreach ($categories as $category)
                                        <div @click="selected = '{{ $category->id }}'; label = '{{ $category->name }}'; open = false" 
                                            class="px-5 py-3 hover:bg-gray-50 hover:text-gray-900 cursor-pointer transition-colors text-sm font-medium"
                                            :class="{'bg-gray-100 text-gray-900': selected == '{{ $category->id }}', 'text-gray-600': selected != '{{ $category->id }}'}">
                                            {{ $category->name }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
                        </div>

                        <!-- Thumbnail -->
                        <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-gray-100">
                            <label class="block text-sm font-bold text-gray-900 mb-3">Thumbnail</label>
                            
                            <div class="relative">
                                <input type="file" name="thumbnail" id="thumbnail" class="hidden" onchange="document.getElementById('file-name').textContent = this.files[0].name">
                                <label for="thumbnail" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-200 rounded-2xl cursor-pointer hover:border-gray-900 hover:bg-gray-50 transition-all group">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <div class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center mb-3 group-hover:bg-white transition-colors">
                                            <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <p class="mb-1 text-sm text-gray-500"><span class="font-bold text-gray-900">Click to upload</span></p>
                                        <p class="text-xs text-gray-400" id="file-name">SVG, PNG, JPG or GIF</p>
                                    </div>
                                </label>
                            </div>
                            <x-input-error class="mt-2" :messages="$errors->get('thumbnail')" />
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
