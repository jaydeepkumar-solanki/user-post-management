<header class="sticky top-0 z-50 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-5 sm:px-8">

    <div class="flex items-center gap-3">
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white">
            <i class="fa-solid fa-layer-group"></i>
        </div>

        <span class="text-lg font-semibold tracking-tight text-slate-900">
            User Posts
        </span>
    </div>

    <div class="flex items-center gap-4">
        <span class="hidden text-sm text-slate-500 sm:block">
            Welcome back!
        </span>

        <form action="{{ route('logout.destroy') }}" method="POST">
            @csrf

            <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">
                Logout
            </button>
        </form>
    </div>

</header>
