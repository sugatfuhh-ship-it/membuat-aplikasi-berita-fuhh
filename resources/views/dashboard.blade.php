<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Welcome Card -->
                    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl shadow-xl p-8 text-white relative overflow-hidden group">
                        <div class="absolute -right-10 -top-10 bg-white opacity-10 w-40 h-40 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10">
                            <h3 class="text-3xl font-extrabold mb-2">Hello, {{ Auth::user()->name }}! 👋</h3>
                            <p class="text-indigo-100 text-lg mb-6">You are logged in as a <span class="bg-white/20 px-2 py-1 rounded text-white font-bold">{{ ucfirst(Auth::user()->role) }}</span>.</p>
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-white text-indigo-600 rounded-lg font-bold shadow hover:bg-indigo-50 transition transform hover:-translate-y-1">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Manage Profile
                            </a>
                        </div>
                    </div>

                    <!-- Quick Action Card -->
                    <div class="bg-gradient-to-br from-emerald-400 to-green-600 rounded-2xl shadow-xl p-8 text-white relative overflow-hidden group">
                        <div class="absolute -right-10 -bottom-10 bg-white opacity-10 w-40 h-40 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10">
                            <h3 class="text-2xl font-bold mb-3">Discover Content 🚀</h3>
                            <p class="text-green-50 text-lg mb-6">Catch up on the latest news, trending stories, and updates from the community.</p>
                            <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 bg-white text-green-600 rounded-lg font-bold shadow hover:bg-green-50 transition transform hover:-translate-y-1">
                                Go to Homepage
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
