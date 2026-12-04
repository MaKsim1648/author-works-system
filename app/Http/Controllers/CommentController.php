<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    // Сохранение нового комментария
    public function store(Request $request, Work $work)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $work->comments()->create([
            'user_id' => Auth::id(),
            'body' => $data['body'],
        ]);

        return back()->with('success', 'Комментарий добавлен!');
    }

    // Удаление комментария (своего или автором произведения)
    public function destroy(Comment $comment)
    {
        abort_if(
            Auth::id() !== $comment->user_id && Auth::id() !== $comment->work->user_id,
            403
        );

        $comment->delete();

        return back()->with('success', 'Комментарий удалён.');
    }
}
