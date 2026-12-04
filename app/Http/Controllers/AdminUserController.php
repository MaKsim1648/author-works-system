<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    // Список всех пользователей (видит только модератор)
    public function index()
    {
        abort_unless(Auth::user()->isModerator(), 403, 'Доступ запрещён.');

        $users = User::orderBy('id')->get();
        return view('admin.users', compact('users'));
    }

    // Изменение роли пользователя
    public function updateRole(Request $request, User $user)
    {
        abort_unless(Auth::user()->isModerator(), 403);

        // Защита, чтобы модератор случайно не снял права с самого себя
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Нельзя изменить роль самому себе.');
        }

        $data = $request->validate([
            'role' => ['required', 'in:user,author,moderator'],
        ]);

        $user->update(['role' => $data['role']]);

        return back()->with('success', "Роль пользователя {$user->name} обновлена!");
    }
}
