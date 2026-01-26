<section>
    <header class="mb-8">
        <h2 class="text-xl font-bold text-gray-900">
            {{ __('Profile Information') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __("Update your account's profile information.") }}
        </p>
    </header>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('patch')

        @php $isAdmin = $user->role === 'admin'; @endphp

        <!-- Avatar Section -->
        <div class="flex items-center gap-6 mb-8">
            <div class="relative group">
                <div class="w-24 h-24 rounded-full bg-gray-100 flex items-center justify-center overflow-hidden border-4 border-white shadow-lg">
                    @if ($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                    @else
                        <span class="text-3xl font-bold text-gray-400">{{ strtoupper(substr($user->username, 0, 1)) }}</span>
                    @endif
                </div>
                @if(!$isAdmin)
                    <label for="avatar" class="absolute bottom-0 right-0 bg-gray-900 text-white p-2 rounded-full cursor-pointer hover:bg-gray-700 transition-colors shadow-md transform hover:scale-110">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </label>
                    <input id="avatar" name="avatar" type="file" class="hidden" />
                @endif
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900">{{ $user->name }}</h3>
                <p class="text-sm text-gray-500 capitalize">{{ $user->role }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-bold text-gray-900 mb-2">Username</label>
                <input id="username" name="username" type="text" class="w-full px-5 py-3 bg-gray-50 border-transparent rounded-xl text-gray-900 font-medium focus:bg-white focus:border-gray-900 focus:ring-0 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                    value="{{ old('username', $user->username) }}" @disabled($isAdmin) required>
                <x-input-error class="mt-2" :messages="$errors->get('username')" />
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-bold text-gray-900 mb-2">Email</label>
                <input id="email" name="email" type="email" class="w-full px-5 py-3 bg-gray-50 border-transparent rounded-xl text-gray-900 font-medium focus:bg-white focus:border-gray-900 focus:ring-0 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                    value="{{ old('email', $user->email) }}" @disabled($isAdmin) required>
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>
        </div>

        <!-- Bio -->
        <div>
            <label for="bio" class="block text-sm font-bold text-gray-900 mb-2">Bio</label>
            <textarea id="bio" name="bio" rows="4" class="w-full px-5 py-3 bg-gray-50 border-transparent rounded-xl text-gray-900 font-medium focus:bg-white focus:border-gray-900 focus:ring-0 transition-all disabled:opacity-50 disabled:cursor-not-allowed resize-none"
                @disabled($isAdmin)>{{ old('bio', $user->bio) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>

        <!-- Submit -->
        <div class="flex items-center gap-4">
            @if (!$isAdmin)
                <button type="submit" class="px-6 py-3 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-xl shadow-lg shadow-gray-900/20 transition-all transform hover:-translate-y-0.5">
                    {{ __('Save Changes') }}
                </button>
            @else
                <button type="button" disabled class="px-6 py-3 bg-gray-300 text-gray-500 font-bold rounded-xl cursor-not-allowed">
                    {{ __('Save Changes') }}
                </button>
                <p class="text-xs text-gray-400">Admin profile cannot be edited here.</p>
            @endif

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600 font-bold">
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
