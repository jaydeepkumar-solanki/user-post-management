@extends('user.layout.app')

@section('title', 'Dashboard')

@section('heading', 'Posts Management')

@section('subheading', 'Manage, organize and keep track of all your posts.')

@section('content')

    <div class="space-y-6">

        {{-- Dashboard Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-lg font-semibold text-slate-900">
                    All Posts
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    View and manage your published posts.
                </p>
            </div>

            <a href="{{ route('post.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">

                <i class="fa-solid fa-plus"></i>
                Create New Post

            </a>

        </div>

        {{-- Posts Count --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Posts
                        </p>

                        <h3 class="mt-2 text-3xl font-bold text-slate-900">
                            {{ $posts->count() }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <i class="fa-solid fa-newspaper text-xl"></i>
                    </div>

                </div>
            </div>

        </div>

        {{-- Posts Table --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- Table Header --}}
            <div
                class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h3 class="font-semibold text-slate-900">
                        Your Posts
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        A list of all your posts.
                    </p>
                </div>

                <span class="w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                    {{ $posts->count() }} Posts
                </span>

            </div>

            {{-- Responsive Table --}}
            <div class="overflow-x-auto">

                <table class="w-full min-w-[750px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">

                        <tr>
                            <th class="px-6 py-4 font-semibold">Sr. No.</th>
                            <th class="px-6 py-4 font-semibold">Title</th>
                            <th class="px-6 py-4 font-semibold">Description</th>
                            <th class="px-6 py-4 font-semibold">Image</th>
                            <th class="px-6 py-4 text-center font-semibold">Actions</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($posts as $post)
                            <tr class="transition hover:bg-slate-50">

                                {{-- Serial Number --}}
                                <td class="whitespace-nowrap px-6 py-4 text-slate-500">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- Title --}}
                                <td class="max-w-[200px] px-6 py-4">
                                    <p class="truncate font-semibold text-slate-900">
                                        {{ $post->post_title }}
                                    </p>
                                </td>

                                {{-- Description --}}
                                <td class="max-w-[300px] px-6 py-4">
                                    <p class="line-clamp-2 text-slate-500">
                                        {{ $post->description }}
                                    </p>
                                </td>

                                {{-- Image --}}
                                <td class="px-6 py-4">
                                    @if ($post->image)
                                        @php
                                            $imageUrl = Str::startsWith($post->image, ['http://', 'https://'])
                                                ? $post->image
                                                : asset('post/images/' . $post->image);
                                        @endphp

                                        <img src="{{ $imageUrl }}" alt="{{ $post->post_title }}"
                                            class="h-16 w-20 rounded-lg border border-slate-200 object-cover"
                                            loading="lazy">
                                    @else
                                        <div
                                            class="flex h-16 w-20 items-center justify-center rounded-lg bg-slate-100 text-slate-400">
                                            <i class="fa-solid fa-image text-xl"></i>
                                        </div>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="px-6 py-4">

                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('post.edit', $post->id) }}"
                                            class="inline-flex items-center gap-2 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-100">

                                            <i class="fa-solid fa-pen-to-square"></i>
                                            Edit

                                        </a>

                                        <form action="{{ route('post.destroy', $post->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this post?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">

                                                <i class="fa-solid fa-trash"></i>
                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">

                                    <div
                                        class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <i class="fa-solid fa-newspaper text-2xl"></i>
                                    </div>

                                    <h3 class="mt-4 font-semibold text-slate-900">
                                        No posts found
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        You haven't created any posts yet.
                                    </p>

                                    <a href="{{ route('post.create') }}"
                                        class="mt-5 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">

                                        <i class="fa-solid fa-plus"></i>
                                        Create Your First Post

                                    </a>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Table Footer --}}
            @if ($posts->count() > 0)
                <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">

                    <p class="text-sm text-slate-500">
                        Showing <span class="font-semibold text-slate-800">{{ $posts->count() }}</span>
                        {{ Str::plural('post', $posts->count()) }}
                    </p>

                </div>
            @endif

        </div>

    </div>

@endsection
