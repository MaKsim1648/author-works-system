<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Редактирование: {{ $work->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('works.update', $work) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Название произведения</label>
                        <input type="text" name="title" value="{{ old('title', $work->title) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Жанр / Категория</label>
                        <select name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected($work->category_id == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Новая обложка (оставьте пустым, чтобы не менять)</label>
                        <input type="file" name="cover_image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Аннотация</label>
                        <textarea name="annotation" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('annotation', $work->annotation) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Текст произведения</label>
                        <textarea name="content" rows="12" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('content', $work->content) }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700">Статус</label>
                        <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="published" @selected($work->status == 'published')>Опубликовано</option>
                            <option value="draft" @selected($work->status == 'draft')>Черновик</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('works.show', $work) }}" class="px-4 py-2 bg-gray-200 rounded-md text-sm">Отмена</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                            Обновить
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
