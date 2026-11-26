<x-layouts.app title="会員登録">
    <div class="max-w-sm mx-auto bg-white border border-gray-200 rounded-lg p-6">
        <h1 class="text-lg font-semibold mb-6">会員登録</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <x-ui.input-label for="name" value="名前" />
                <x-ui.text-input id="name" name="name" type="text" value="{{ old('name') }}" />
                <x-ui.input-error :messages="$errors->get('name')" />
            </div>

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

            <div>
                <x-ui.input-label for="password_confirmation" value="パスワード（確認）" />
                <x-ui.text-input id="password_confirmation" name="password_confirmation" type="password" />
            </div>

            <x-ui.button>登録する</x-ui.button>
        </form>

        <p class="mt-4 text-sm text-gray-600">
            すでにアカウントをお持ちの方は
            <a href="{{ route('login') }}" class="text-gray-900 underline">ログイン</a>
        </p>
    </div>
</x-layouts.app>
