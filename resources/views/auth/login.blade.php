<x-layouts.app title="ログイン">
    <div class="max-w-sm mx-auto bg-white border border-gray-200 rounded-lg p-6">
        <h1 class="text-lg font-semibold mb-6">ログイン</h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <x-ui.input-label for="email" value="メールアドレス" />
                <x-ui.text-input id="email" name="email" type="email" value="{{ old('email') }}" />
                <x-ui.input-error :messages="$errors->get('email')" />
            </div>

            <div>
                <x-ui.input-label for="password" value="パスワード" />
                <x-ui.text-input id="password" name="password" type="password" />
                <x-ui.input-error :messages="$errors->get('password')" />
            </div>

            <x-ui.button>ログイン</x-ui.button>
        </form>

        <p class="mt-4 text-sm text-gray-600">
            アカウントをお持ちでない方は
            <a href="{{ route('register') }}" class="text-gray-900 underline">会員登録</a>
        </p>
    </div>
</x-layouts.app>
