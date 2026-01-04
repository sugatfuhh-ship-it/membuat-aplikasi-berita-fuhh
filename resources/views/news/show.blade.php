<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $news->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                 @if($news->image)
                    <img src="{{ asset('storage/' . $news->image) }}" class="w-full h-96 object-cover">
                @endif
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between text-gray-500 text-sm mb-4">
                        <span>By {{ $news->user->name }} in <span class="text-blue-500 font-bold">{{ $news->category->name }}</span></span>
                        <span>{{ $news->created_at->format('F d, Y') }}</span>
                    </div>
                    
                    <div class="prose max-w-none">
                        {!! $news->content !!}
                    </div>
                </div>
            </div>

            <!-- Comments Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Comments ({{ $news->comments->count() }})</h3>

                @foreach($news->comments as $comment)
                    <div class="mb-4 border-b pb-4">
                        <div class="font-bold">{{ $comment->name }} <span class="text-xs text-gray-500 font-normal">{{ $comment->created_at->diffForHumans() }}</span></div>
                        <p class="text-gray-700 mt-1">{{ $comment->content }}</p>
                    </div>
                @endforeach

                <div class="mt-8">
                    <h4 class="font-bold mb-2">Leave a Comment</h4>
                    @if(session('success'))
                        <div class="mb-4 p-2 bg-green-100 text-green-700 rounded text-sm">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('comments.store', $news) }}" method="POST">
                        @csrf
                        <div class="mb-4 grid grid-cols-2 gap-4">
                             <div>
                                <label class="block text-gray-700 text-sm">Name</label>
                                <input type="text" name="name" class="w-full border-gray-300 rounded mt-1" required>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm">Email</label>
                                <input type="email" name="email" class="w-full border-gray-300 rounded mt-1" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm">Comment</label>
                            <textarea name="content" class="w-full border-gray-300 rounded mt-1" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Post Comment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
