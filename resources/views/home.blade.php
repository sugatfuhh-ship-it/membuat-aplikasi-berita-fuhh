<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center bg-white">
            <div>
                <h2 class="font-outfit font-black text-4xl text-gray-900 leading-tight tracking-tight">
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">Latest Headlines</span> 📰
                </h2>
                <p class="text-gray-500 text-sm mt-1">Stay updated with the most trending stories.</p>
            </div>
            @if(Auth::guard('web')->check() && Auth::user()->role === 'admin')
                <a href="{{ route('admin.news.create') }}" class="group relative inline-flex items-center justify-center px-6 py-2 text-sm font-bold text-white transition-all duration-200 bg-indigo-600 font-pj rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600 hover:bg-indigo-700">
                    <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Post News
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($news as $article)
                    <article class="flex flex-col bg-white rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 ease-in-out transform hover:-translate-y-2 border border-gray-100 overflow-hidden group">
                        @if($article->image)
                            <div class="relative h-56 w-full overflow-hidden">
                                @if(Str::startsWith($article->image, 'http'))
                                    <img src="{{ $article->image }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                @else
                                    <img src="{{ asset('storage/' . $article->image) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                @endif
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 text-xs font-bold text-white uppercase tracking-wider bg-blue-600/90 backdrop-blur-sm rounded-full shadow-lg">
                                        {{ $article->category->name }}
                                    </span>
                                </div>
                            </div>
                        @else
                            <div class="h-56 w-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                            </div>
                        @endif
                        
                        <div class="p-6 flex-1 flex flex-col">
                            <h3 class="text-xl font-extrabold text-gray-900 leading-tight mb-3 group-hover:text-indigo-600 transition-colors">
                                <a href="{{ route('news.show', $article->slug) }}" class="block">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            
                            <p class="text-gray-500 text-sm mb-6 flex-1 line-clamp-3 leading-relaxed">
                                {{ Str::limit(strip_tags($article->content), 120) }}
                            </p>
                            
                            <div class="flex items-center justify-between pt-4 border-t border-gray-50 mt-auto">
                                <div class="flex items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($article->user->name) }}&color=7F9CF5&background=EBF4FF" alt="{{ $article->user->name }}" class="w-9 h-9 rounded-full ring-2 ring-white shadow-sm mr-3">
                                    <div class="text-xs">
                                        <p class="font-bold text-gray-900">{{ $article->user->name }}</p>
                                        <p class="text-gray-400">{{ $article->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('news.show', $article->slug) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-colors duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            
            <div class="mt-12 px-4">
                {{ $news->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
