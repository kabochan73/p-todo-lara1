<x-layouts.app title="会員登録">
    <div class="max-w-sm mx-auto bg-white border border-gray-200 rounded-lg p-6">
        <h1 class="text-lg font-semibold mb-6">会員登録</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium mb-1">名前</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}"
                       class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">メールアドレス</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">パスワード</label>
                <input id="password" name="password" type="password"
                       class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium mb-1">パスワード（確認）</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
            </div>

            <button type="submit"
                    class="w-full rounded bg-gray-900 text-white text-sm font-medium py-2 hover:bg-gray-700">
                登録する
            </button>
        </form>

        <p class="mt-4 text-sm text-gray-600">
            すでにアカウントをお持ちの方は
            <a href="{{ route('login') }}" class="text-gray-900 underline">ログイン</a>
        </p>
    </div>
</x-layouts.app>
