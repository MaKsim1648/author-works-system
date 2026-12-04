<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Управление пользователями (Панель модератора)
            </h2>
            <a href="{{ route('works.index') }}" class="text-sm text-indigo-600 hover:underline">
                ← Вернуться в каталог
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b text-gray-600 text-sm">
                            <th class="py-3 px-4">ID</th>
                            <th class="py-3 px-4">Имя</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Текущая роль</th>
                            <th class="py-3 px-4">Назначить роль</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr class="border-b last:border-b-0 hover:bg-gray-50">
                                <td class="py-3 px-4 text-sm">{{ $user->id }}</td>
                                <td class="py-3 px-4 font-medium">{{ $user->name }}</td>
                                <td class="py-3 px-4 text-sm text-gray-500">{{ $user->email }}</td>
                                <td class="py-3 px-4 text-sm">
                                    @if($user->role === 'moderator')
                                        <span style="background:#fee2e2; color:#991b1b; padding:2px 8px; border-radius:4px;">Модератор</span>
                                    @elseif($user->role === 'author')
                                        <span style="background:#e0e7ff; color:#3730a3; padding:2px 8px; border-radius:4px;">Писатель</span>
                                    @else
                                        <span style="background:#f3f4f6; color:#374151; padding:2px 8px; border-radius:4px;">Читатель</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.updateRole', $user) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="rounded-md border-gray-300 text-sm">
                                                <option value="user" @selected($user->role === 'user')>Читатель</option>
                                                <option value="author" @selected($user->role === 'author')>Писатель</option>
                                                <option value="moderator" @selected($user->role === 'moderator')>Модератор</option>
                                            </select>
                                            <button type="submit" style="background-color: #4f46e5; color: #ffffff; padding: 6px 12px; border-radius: 6px; font-size: 13px; cursor: pointer;">
                                                Сохранить
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">Это вы</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
