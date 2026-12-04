<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WorkController extends Controller
{
    // Список всех опубликованных произведений (каталог)
    public function index()
    {
        $works = Work::with(['author', 'category'])
            ->where('status', 'published')
            ->latest()
            ->paginate(10);

        return view('works.index', compact('works'));
    }

    // Форма создания произведения (только для author и moderator)
    public function create()
    {
        abort_unless(Auth::user()->canCreateWorks(), 403, 'Только авторы могут публиковать произведения.');

        $categories = Category::all();
        return view('works.create', compact('categories'));
    }

    // Сохранение нового произведения в БД (только для author и moderator)
    public function store(Request $request)
    {
        abort_unless(Auth::user()->canCreateWorks(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'annotation' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $data['user_id'] = Auth::id();
        $data['slug'] = Str::slug($data['title']) . '-' . time();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        Work::create($data);

        return redirect()->route('works.index')->with('success', 'Произведение успешно сохранено!');
    }

    // Страница чтения одного произведения (доступна всем)
    public function show(Work $work)
    {
        $work->load(['author', 'category', 'comments.user']);
        return view('works.show', compact('work'));
    }

    // Форма редактирования (только автор своего произведения)
    public function edit(Work $work)
    {
        abort_if($work->user_id !== Auth::id(), 403);

        $categories = Category::all();
        return view('works.edit', compact('work', 'categories'));
    }

    // Обновление произведения (только автор своего произведения)
    public function update(Request $request, Work $work)
    {
        abort_if($work->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'annotation' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:draft,published'],
        ]);

        if ($request->hasFile('cover_image')) {
            if ($work->cover_image) {
                Storage::disk('public')->delete($work->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $work->update($data);

        return redirect()->route('works.show', $work)->with('success', 'Произведение обновлено!');
    }

    // Удаление произведения (своё ИЛИ любое, если это модератор)
    public function destroy(Work $work)
    {
        abort_unless(
            Auth::id() === $work->user_id || Auth::user()->isModerator(),
            403
        );

        if ($work->cover_image) {
            Storage::disk('public')->delete($work->cover_image);
        }
        $work->delete();

        return redirect()->route('works.index')->with('success', 'Произведение удалено.');
    }
}

