<x-layouts.app title="Todo一覧">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-lg font-semibold">Todo一覧</h1>
        <a href="{{ route('todos.create') }}"
           class="rounded bg-gray-900 text-white text-sm font-medium px-4 py-2 hover:bg-gray-700">
            新規作成
        </a>
    </div>

    @if ($todos->isEmpty())
        <p class="text-sm text-gray-500">Todoがまだありません。</p>
    @else
        <ul class="space-y-2">
            @foreach ($todos as $todo)
                <li class="flex items-center justify-between bg-white border border-gray-200 rounded-lg px-4 py-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <form method="POST" action="{{ route('todos.toggle', $todo) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="shrink-0" aria-label="完了状態を切り替える">
                                <span class="inline-block w-4 h-4 rounded-full border border-gray-400 {{ $todo->is_completed ? 'bg-gray-900' : '' }}"></span>
                            </button>
                        </form>

                        <span class="truncate {{ $todo->is_completed ? 'line-through text-gray-400' : '' }}">
                            {{ $todo->title }}
                        </span>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('todos.edit', $todo) }}" class="text-sm text-gray-600 hover:text-gray-900">
                            編集
                        </a>

                        <form method="POST" action="{{ route('todos.destroy', $todo) }}"
                              onsubmit="return confirm('このTodoを削除しますか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:text-red-800">
                                削除
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>
