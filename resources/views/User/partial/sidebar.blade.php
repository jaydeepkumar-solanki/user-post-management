<div class="flex h-full min-h-[calc(100vh-64px)] flex-col px-4 py-6">

    <p class="mb-5 px-3 text-xs font-semibold uppercase tracking-widest text-slate-500">
        Main Menu
    </p>

    <nav class="space-y-2">

        <a href="{{ route('dashboard.index') }}"
            class="flex items-center gap-3 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-500">

            <i class="fa-solid fa-newspaper w-5"></i>
            Posts

        </a>

    </nav>

    <div class="mt-auto border-t border-slate-700 pt-5">
        <p class="px-3 text-xs text-slate-500">
            User Post Management
        </p>
    </div>

</div>
