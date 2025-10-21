<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Selamat datang, Admin 👋</h3>
                
                <ul class="list-disc ml-6 space-y-2">
                    <li><a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:underline">Kelola Pengguna</a></li>
                    <li><a href="{{ route('articles.index') }}" class="text-blue-600 hover:underline">Kelola Artikel</a></li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
