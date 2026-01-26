<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Account Settings</h2>
                    <p class="text-gray-500 mt-1">Manage your profile information and security.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left Column: Profile Info -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white p-8 shadow-sm rounded-[2rem] border border-gray-100">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <!-- Right Column: Password & Delete -->
                <div class="space-y-8">
                    <div class="bg-white p-8 shadow-sm rounded-[2rem] border border-gray-100">
                        @include('profile.partials.update-password-form')
                    </div>

                    <div class="bg-white p-8 shadow-sm rounded-[2rem] border border-gray-100">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
