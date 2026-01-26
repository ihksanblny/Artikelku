<section>
    <header class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">
            {{ __('Update Password') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-sm font-bold text-gray-900 mb-2">Current Password</label>
            <input id="update_password_current_password" name="current_password" type="password" class="w-full px-5 py-3 bg-gray-50 border-transparent rounded-xl text-gray-900 font-medium focus:bg-white focus:border-gray-900 focus:ring-0 transition-all" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-bold text-gray-900 mb-2">New Password</label>
            <input id="update_password_password" name="password" type="password" class="w-full px-5 py-3 bg-gray-50 border-transparent rounded-xl text-gray-900 font-medium focus:bg-white focus:border-gray-900 focus:ring-0 transition-all" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-bold text-gray-900 mb-2">Confirm Password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-full px-5 py-3 bg-gray-50 border-transparent rounded-xl text-gray-900 font-medium focus:bg-white focus:border-gray-900 focus:ring-0 transition-all" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="px-6 py-3 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-xl shadow-lg shadow-gray-900/20 transition-all transform hover:-translate-y-0.5">
                {{ __('Update Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600 font-bold">
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
