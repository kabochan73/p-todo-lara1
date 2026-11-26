<x-layouts.app title="Todo新規作成">
    <div class="max-w-md mx-auto bg-white border border-gray-200 rounded-lg p-6">
        <h1 class="text-lg font-semibold mb-6">Todo新規作成</h1>

        <form method="POST" action="{{ route('todos.store') }}" class="space-y-4">
            @csrf

            <div>
                <x-ui.input-label for="title" value="タイトル" />
                <x-ui.text-input id="title" name="title" type="text" value="{{ old('title') }}" />
                <x-ui.input-error :messages="$errors->get('title')" />
            </div>

            <div>
                <x-ui.input-label for="description" value="詳細（任意）" />
                <x-ui.textarea id="description" name="description">{{ old('description') }}</x-ui.textarea>
                <x-ui.input-error :messages="$errors->get('description')" />
            </div>

            <x-ui.button>登録する</x-ui.button>
        </form>

        <p class="mt-4 text-sm text-gray-600">
            <a href="{{ route('todos.index') }}" class="text-gray-900 underline">Todo一覧に戻る</a>
        </p>
    </div>
</x-layouts.app>
