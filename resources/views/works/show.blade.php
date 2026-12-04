<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $work->title }}
            </h2>
            @if(auth()->id() === $work->user_id)
                <div class="flex gap-2">
                    <a href="{{ route('works.edit', $work) }}" class="px-3 py-1 bg-yellow-500 text-white rounded text-sm">Редактировать</a>
                    <form method="POST" action="{{ route('works.destroy', $work) }}" onsubmit="return confirm('Удалить произведение?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-sm">Удалить</button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Карточка произведения -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 mb-6">
                <div class="flex items-start gap-6 mb-6 pb-6 border-b">
                    @if($work->cover_image)
                        <img src="{{ asset('storage/' . $work->cover_image) }}" alt="Обложка" class="w-36 h-52 object-cover rounded shadow">
                    @endif
                    <div>
                        <span class="text-sm text-indigo-600 font-semibold">{{ $work->category->name }}</span>
                        <h1 class="text-2xl font-bold text-gray-900 mt-1">{{ $work->title }}</h1>
                        <p class="text-gray-600 mt-2">Автор: <strong>{{ $work->author->name }}</strong></p>
                        <p class="text-gray-400 text-xs mt-1">Опубликовано: {{ $work->created_at->format('d.m.Y') }}</p>
                        @if($work->annotation)
                            <p class="mt-4 text-gray-700 italic">{{ $work->annotation }}</p>
                        @endif
                    </div>
                </div>

                <div class="prose max-w-none text-gray-800 whitespace-pre-line leading-relaxed">
                    {{ $work->content }}
                </div>
            </div>

            <!-- Блок комментариев -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">
                    Комментарии ({{ $work->comments->count() }})
                </h3>

                @auth
                    <form method="POST" action="{{ route('comments.store', $work) }}" class="mb-6">
                        @csrf
                        <textarea name="body" rows="3" required placeholder="Напишите ваш отзыв о произведении..." class="w-full rounded-md border-gray-300 shadow-sm"></textarea>
                        @error('body')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <div class="mt-3 flex justify-end">
                            <button type="submit" style="background-color: #4f46e5; color: #ffffff; padding: 8px 16px; border-radius: 6px; font-size: 14px; cursor: pointer;">
                                Отправить комментарий
                            </button>
                        </div>
                    </form>
                @else
                    <p class="text-sm text-gray-500 mb-6">
                        Чтобы оставить комментарий, <a href="{{ route('login') }}" class="text-indigo-600 underline">войдите в систему</a>.
                    </p>
                @endauth

                <div class="space-y-4">
                    @forelse($work->comments()->latest()->get() as $comment)
                        <div class="border-b pb-4 last:border-b-0">
                            <div class="flex justify-between items-center">
                                <div>
                                    <span class="font-semibold text-sm text-gray-900">{{ $comment->user->name }}</span>
                                    <span class="text-xs text-gray-400 ml-2">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                                </div>
                                @if(auth()->id() === $comment->user_id || auth()->id() === $work->user_id)
                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-500 hover:underline">Удалить</button>
                                    </form>
                                @endif
                            </div>
                            <p class="text-gray-700 text-sm mt-1">{{ $comment->body }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Комментариев пока нет. Будьте первым!</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
