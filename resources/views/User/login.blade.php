<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Login | User Post Management</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 py-10">

    <div class="w-full max-w-md">

        {{-- Logo / Branding --}}
        <div class="mb-8 text-center">

            <div
                class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-200">
                <i class="fa-solid fa-layer-group text-2xl"></i>
            </div>

            <h1 class="mt-5 text-2xl font-bold tracking-tight text-slate-900">
                Welcome Back
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Sign in to your account to continue.
            </p>

        </div>

        {{-- Login Card --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('login.auth') }}" method="POST" class="space-y-5">

                @csrf

                {{-- Email --}}
                <div>

                    <label for="email" class="mb-2 block text-sm font-medium text-slate-700">
                        Email Address
                    </label>

                    <div class="relative">

                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <i class="fa-regular fa-envelope"></i>
                        </div>

                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            placeholder="Enter your email" autocomplete="email" required
                            class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50">

                    </div>

                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Password --}}
                <div>

                    <label for="password" class="mb-2 block text-sm font-medium text-slate-700">
                        Password
                    </label>

                    <div class="relative">

                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <i class="fa-solid fa-lock"></i>
                        </div>

                        <input type="password" name="password" id="password" placeholder="Enter your password"
                            autocomplete="current-password" required
                            class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50">

                    </div>

                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Submit Button --}}
                <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-100">

                    Sign In
                    <i class="fa-solid fa-arrow-right text-xs"></i>

                </button>

            </form>

            {{-- Register Link --}}
            <div class="mt-6 border-t border-slate-100 pt-5 text-center">

                <p class="text-sm text-slate-500">
                    Don't have an account?

                    <a href="{{ route('register.index') }}"
                        class="font-semibold text-indigo-600 transition hover:text-indigo-700">
                        Create Account
                    </a>
                </p>

            </div>

        </div>

        {{-- Notifications --}}
        @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))
            <div class="notification mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc space-y-1 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div
                class="notification mt-4 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div
                class="notification mt-4 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- Footer --}}
        <p class="mt-8 text-center text-xs text-slate-400">
            © {{ date('Y') }} User Post Management. All rights reserved.
        </p>

    </div>

    {{-- Auto-hide Notifications --}}
    <script>
        setTimeout(() => {
            document.querySelectorAll('.notification').forEach((element) => {
                element.style.transition = 'opacity 0.3s ease';
                element.style.opacity = '0';

                setTimeout(() => element.remove(), 300);
            });
        }, 3000);
    </script>

</body>

</html>
