<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoRequest;
use App\Models\Todo;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TodoController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        return view('todos.index', ['todos' => $user->todos()->latest()->get()]);
    }

    public function create(): View
    {
        return view('todos.create');
    }

    public function store(TodoRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $user->todos()->create($request->validated());

        return redirect()->route('todos.index')->with('status', 'Todoを作成しました。');
    }

    public function edit(Todo $todo): View
    {
        Gate::authorize('update', $todo);

        return view('todos.edit', ['todo' => $todo]);
    }

    public function update(TodoRequest $request, Todo $todo): RedirectResponse
    {
        Gate::authorize('update', $todo);

        $todo->update($request->validated());

        return redirect()->route('todos.index')->with('status', 'Todoを更新しました。');
    }

    public function destroy(Todo $todo): RedirectResponse
    {
        Gate::authorize('delete', $todo);

        $todo->delete();

        return redirect()->route('todos.index')->with('status', 'Todoを削除しました。');
    }

    public function toggle(Todo $todo): RedirectResponse
    {
        Gate::authorize('update', $todo);

        $todo->update(['is_completed' => ! $todo->is_completed]);

        return redirect()->route('todos.index');
    }
}
