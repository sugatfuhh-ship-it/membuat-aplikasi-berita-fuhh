<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Comments') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-100 border-b">
                                <th class="text-left py-2 px-4">Author</th>
                                <th class="text-left py-2 px-4">News</th>
                                <th class="text-left py-2 px-4">Content</th>
                                <th class="text-left py-2 px-4">Status</th>
                                <th class="text-left py-2 px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($comments as $comment)
                                <tr class="border-b">
                                    <td class="py-2 px-4">
                                        {{ $comment->name }}<br>
                                        <span class="text-xs text-gray-500">{{ $comment->email }}</span>
                                    </td>
                                    <td class="py-2 px-4">{{ $comment->news->title }}</td>
                                    <td class="py-2 px-4 text-sm">{{ Str::limit($comment->content, 50) }}</td>
                                    <td class="py-2 px-4">
                                         <span class="px-2 py-1 text-xs rounded {{ $comment->is_approved ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                            {{ $comment->is_approved ? 'Approved' : 'Pending' }}
                                        </span>
                                    </td>
                                    <td class="py-2 px-4 flex space-x-2">
                                        <form action="{{ route('admin.comments.update', $comment) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="text-blue-500 hover:underline">{{ $comment->is_approved ? 'Reject' : 'Approve' }}</button>
                                        </form>
                                        <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:underline">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $comments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
