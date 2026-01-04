<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit News') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="title" class="block text-gray-700">Title</label>
                            <input type="text" name="title" id="title" value="{{ $news->title }}" class="w-full border-gray-300 rounded mt-1" required oninput="document.getElementById('slug').value = this.value.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');">
                        </div>
                        <div class="mb-4">
                            <label for="slug" class="block text-gray-700">Slug</label>
                            <input type="text" name="slug" id="slug" value="{{ $news->slug }}" class="w-full border-gray-300 rounded mt-1" required>
                        </div>
                         <div class="mb-4">
                            <label for="category_id" class="block text-gray-700">Category</label>
                            <select name="category_id" id="category_id" class="w-full border-gray-300 rounded mt-1" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $news->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="image" class="block text-gray-700">Thumbnail</label>
                            @if($news->image)
                                <img src="{{ asset('storage/' . $news->image) }}" class="w-32 mb-2">
                            @endif
                            <input type="file" name="image" id="image" class="w-full border-gray-300 rounded mt-1">
                        </div>
                        <div class="mb-4">
                            <label for="editor" class="block text-gray-700">Content</label>
                            <textarea name="content" id="editor">{{ $news->content }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label for="status" class="block text-gray-700">Status</label>
                            <select name="status" id="status" class="w-full border-gray-300 rounded mt-1">
                                <option value="draft" {{ $news->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ $news->status == 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create( document.querySelector( '#editor' ) )
            .catch( error => {
                console.error( error );
            } );
    </script>
</x-admin-layout>
