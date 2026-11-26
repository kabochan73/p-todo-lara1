<x-layouts.app title="ログイン">
    <div class="max-w-sm mx-auto bg-white border border-gray-200 rounded-lg p-6">
        <h1 class="text-lg font-semibold mb-6">ログイン</h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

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

            <button type="submit"
                    class="w-full rounded bg-gray-900 text-white text-sm font-medium py-2 hover:bg-gray-700">
                ログイン
            </button>
        </form>

        <p class="mt-4 text-sm text-gray-600">
            アカウントをお持ちでない方は
            <a href="{{ route('register') }}" class="text-gray-900 underline">会員登録</a>
        </p>
    </div>
</x-layouts.app>
