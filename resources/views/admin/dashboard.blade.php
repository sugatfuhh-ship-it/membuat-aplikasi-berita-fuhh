<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- News Stats -->
                        <a href="{{ route('admin.news.index') }}" class="block transform transition-transform hover:scale-105 duration-300">
                            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 shadow-lg text-white h-full">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-blue-100 text-sm font-semibold uppercase tracking-wider">Total News</p>
                                        <p class="text-4xl font-extrabold mt-2">{{ $stats['news'] }}</p>
                                    </div>
                                    <div class="bg-white/20 p-3 rounded-xl">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <!-- Category Stats -->
                        <a href="{{ route('admin.categories.index') }}" class="block transform transition-transform hover:scale-105 duration-300">
                            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 shadow-lg text-white h-full">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-emerald-100 text-sm font-semibold uppercase tracking-wider">Categories</p>
                                        <p class="text-4xl font-extrabold mt-2">{{ $stats['categories'] }}</p>
                                    </div>
                                    <div class="bg-white/20 p-3 rounded-xl">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <!-- Comment Stats -->
                        <a href="{{ route('admin.comments.index') }}" class="block transform transition-transform hover:scale-105 duration-300">
                            <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-6 shadow-lg text-white h-full">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-amber-100 text-sm font-semibold uppercase tracking-wider">Comments</p>
                                        <p class="text-4xl font-extrabold mt-2">{{ $stats['comments'] }}</p>
                                    </div>
                                    <div class="bg-white/20 p-3 rounded-xl">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
