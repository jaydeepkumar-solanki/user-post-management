<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'User Post Management')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

    @include('user.partial.header')

    <div class="flex min-h-[calc(100vh-64px)]">

        {{-- Sidebar --}}
        <aside class="hidden md:block w-64 shrink-0 bg-slate-900">
            @include('user.partial.sidebar')
        </aside>

        {{-- Main Content --}}
        <main class="min-w-0 flex-1 p-4 sm:p-6 lg:p-8">

            <div class="mx-auto max-w-7xl">

                {{-- Page Heading --}}
                @hasSection('heading')
                    <div class="mb-6">
                        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                            @yield('heading')
                        </h1>
                        @hasSection('subheading')
                            <p class="mt-1 text-sm text-slate-500">
                                @yield('subheading')
                            </p>
                        @endif
                    </div>
                @endif

                {{-- Notifications --}}
                @if ($errors->any())
                    <div class="notification mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                            <ul class="list-disc space-y-1 pl-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @if (session('success'))
                    <div
                        class="notification mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="notification mb-5 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Page Content --}}
                @yield('content')

            </div>
        </main>
    </div>

    @include('user.partial.footer')

    <script>
        // Automatically hide notifications after 3 seconds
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
