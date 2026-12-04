<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Каталог авторских произведений
            </h2>
            @auth
                <a href="{{ route('works.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">
                    + Опубликовать произведение
                </a>
            @endauth
        </div>
            @if(auth()->check() && auth()->user()->isModerator())
                    <a href="{{ route('admin.users.index') }}" style="background-color: #1f2937; color: #ffffff; padding: 8px 16px; border-radius: 6px; font-size: 14px; margin-right: 8px;">
                        Управление ролями
                    </a>
                @endif
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($works as $work)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex gap-4">
                        @if($work->cover_image)
                            <img src="{{ asset('storage/' . $work->cover_image) }}" alt="Обложка" class="w-28 h-40 object-cover rounded">
                        @endif
                        <div class="flex-1">
                            <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                                {{ $work->category->name }}
                            </span>
                            <h3 class="text-lg font-bold mt-1">
                                <a href="{{ route('works.show', $work) }}" class="hover:underline text-gray-900">
                                    {{ $work->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">Автор: {{ $work->author->name }}</p>
                            <p class="text-gray-700 text-sm mt-2 line-clamp-3">{{ $work->annotation }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 bg-white p-6 rounded-lg shadow-sm text-center text-gray-500">
                        Опубликованных произведений пока нет. Станьте первым автором!
                    </div>
                @endforelse
            </div>
            

            <div class="mt-6">
                {{ $works->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
