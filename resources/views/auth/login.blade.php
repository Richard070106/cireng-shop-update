<x-guest-layout>

    <div class="w-full max-w-md mx-auto bg-white rounded-3xl shadow-xl p-8">

        <!-- LOGO -->
        <div class="text-center mb-8">

            <img
                src="{{ asset('images/logo-cireng.png') }}"
                alt="CirengShop"
                class="w-28 h-28 mx-auto mb-4 object-contain">

            <h1 class="text-3xl font-bold text-green-600">
                🍢 CirengShop
            </h1>

            <p class="text-gray-500 mt-2">
                Selamat Datang Kembali
            </p>

        </div>

        <!-- SESSION STATUS -->
        <x-auth-session-status
            class="mb-4"
            :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- EMAIL -->
            <div>
                <x-input-label
                    for="email"
                    :value="__('Email')" />

                <x-text-input
                    id="email"
                    class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
                    autocomplete="username" />

                <x-input-error
                    :messages="$errors->get('email')"
                    class="mt-2" />
            </div>

            <!-- PASSWORD -->
            <div class="mt-4">

                <x-input-label
                    for="password"
                    :value="__('Password')" />

                <div class="relative">

                    <x-text-input
                        id="password"
                        class="block mt-1 w-full pr-12"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password" />

                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-3 top-4 text-gray-500">

                        👁️

                    </button>

                </div>

                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2" />

            </div>

            <!-- REMEMBER -->
            <div class="block mt-4">

                <label
                    for="remember_me"
                    class="inline-flex items-center">

                    <input
                        id="remember_me"
                        type="checkbox"
                        class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500"
                        name="remember">

                    <span class="ms-2 text-sm text-gray-600">
                        Remember Me
                    </span>

                </label>

            </div>

            <!-- ACTION -->
            <div class="flex items-center justify-between mt-6">

                @if (Route::has('password.request'))
                    <a
                        class="underline text-sm text-gray-600 hover:text-green-600"
                        href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                @endif

                <x-primary-button>
                    Login
                </x-primary-button>

            </div>

            <!-- REGISTER -->
            <div class="text-center mt-6">

                <p class="text-gray-600">
                    Belum punya akun?
                </p>

                <a
                    href="{{ route('register') }}"
                    class="text-green-600 font-semibold hover:text-green-700">

                    Daftar Sekarang

                </a>

            </div>

        </form>

    </div>

    <script>
        function togglePassword()
        {
            const password =
                document.getElementById('password');

            if(password.type === 'password')
            {
                password.type = 'text';
            }
            else
            {
                password.type = 'password';
            }
        }
    </script>

</x-guest-layout>