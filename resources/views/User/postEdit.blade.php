@extends('user.layout.app')

@section('title', 'Edit Post')

@section('heading', 'Edit Post')

@section('subheading', 'Update your post details and manage its image.')

@section('content')

    <div class="mx-auto max-w-3xl">

        {{-- Back Button --}}
        <div class="mb-5">
            <a href="{{ route('dashboard.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-indigo-600">

                <i class="fa-solid fa-arrow-left"></i>
                Back to Posts

            </a>
        </div>

        {{-- Edit Post Card --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- Card Header --}}
            <div class="border-b border-slate-200 px-6 py-5 sm:px-8">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <i class="fa-solid fa-pen-to-square text-lg"></i>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">
                            Update Post Information
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Make changes to your existing post.
                        </p>
                    </div>

                </div>

            </div>

            {{-- Form --}}
            <form action="{{ route('post.update', $post->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 p-6 sm:p-8">

                @csrf
                @method('PUT')

                {{-- Post Title --}}
                <div>

                    <label for="post_title" class="mb-2 block text-sm font-semibold text-slate-700">
                        Post Title <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="post_title" id="post_title"
                        value="{{ old('post_title', $post->post_title) }}" placeholder="Enter your post title" required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50">

                    @error('post_title')
                        <p class="mt-2 text-xs font-medium text-red-600">
                            <i class="fa-solid fa-circle-exclamation mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Description --}}
                <div>

                    <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                        Description <span class="text-red-500">*</span>
                    </label>

                    <textarea name="description" id="description" rows="5" placeholder="Write something about your post..." required
                        class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50">{{ old('description', $post->description) }}</textarea>

                    @error('description')
                        <p class="mt-2 text-xs font-medium text-red-600">
                            <i class="fa-solid fa-circle-exclamation mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Existing Image --}}
                {{-- Existing Image --}}
                <div>

                    <label class="mb-3 block text-sm font-semibold text-slate-700">
                        Current Post Image
                    </label>

                    @if ($post->image)
                        @php
                            $imageUrl = Str::startsWith($post->image, ['http://', 'https://'])
                                ? $post->image
                                : asset('post/images/' . $post->image);
                        @endphp

                        <div class="inline-block rounded-xl border border-slate-200 bg-slate-50 p-3">

                            <img src="{{ $imageUrl }}" alt="{{ $post->post_title }}"
                                class="max-h-56 max-w-full rounded-lg object-contain">

                            <p class="mt-2 text-xs text-slate-500">
                                Currently uploaded image
                            </p>

                        </div>
                    @else
                        <div
                            class="flex h-36 items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50">

                            <div class="text-center text-slate-400">
                                <i class="fa-solid fa-image text-3xl"></i>
                                <p class="mt-2 text-sm">No existing image available</p>
                            </div>

                        </div>
                    @endif

                </div>

                {{-- Replace Image --}}
                <div>

                    <label for="image" class="mb-2 block text-sm font-semibold text-slate-700">
                        Replace Image
                    </label>

                    <div
                        class="rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 p-6 transition hover:border-indigo-300">

                        <div class="flex flex-col items-center justify-center text-center">

                            <div
                                class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                            </div>

                            <label for="image"
                                class="cursor-pointer text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                                Click to upload a new image
                            </label>

                            <p class="mt-1 text-xs text-slate-500">
                                Leave empty to keep the current image.
                            </p>

                            <input type="file" name="image" id="image" accept="image/*"
                                class="mt-4 block w-full max-w-xs cursor-pointer text-xs text-slate-500 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">

                        </div>

                        {{-- New Image Preview --}}
                        <div id="imagePreviewContainer" class="mt-5 hidden">

                            <p class="mb-2 text-xs font-semibold text-slate-600">
                                New Image Preview
                            </p>

                            <div class="relative inline-block">

                                <img id="imagePreview" src="" alt="New image preview"
                                    class="max-h-56 max-w-full rounded-xl border border-slate-200 object-contain">

                                <button type="button" id="removeImage" aria-label="Remove selected image"
                                    class="absolute -right-2 -top-2 flex h-7 w-7 items-center justify-center rounded-full bg-red-500 text-xs text-white shadow transition hover:bg-red-600">

                                    <i class="fa-solid fa-xmark"></i>

                                </button>

                            </div>

                        </div>

                    </div>

                    @error('image')
                        <p class="mt-2 text-xs font-medium text-red-600">
                            <i class="fa-solid fa-circle-exclamation mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Form Actions --}}
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route('dashboard.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">

                        Cancel

                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-100">

                        <i class="fa-solid fa-floppy-disk"></i>
                        Update Post

                    </button>

                </div>

            </form>

        </div>

    </div>

    {{-- Image Preview Script --}}
    <script>
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');
        const previewContainer = document.getElementById('imagePreviewContainer');
        const removeImageButton = document.getElementById('removeImage');

        let previewUrl = null;

        imageInput.addEventListener('change', function() {

            const file = this.files[0];

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (!file) {
                previewContainer.classList.add('hidden');
                imagePreview.src = '';
                return;
            }

            if (!file.type.startsWith('image/')) {
                alert('Please select a valid image file.');
                this.value = '';
                previewContainer.classList.add('hidden');
                return;
            }

            previewUrl = URL.createObjectURL(file);

            imagePreview.src = previewUrl;
            previewContainer.classList.remove('hidden');

        });

        removeImageButton.addEventListener('click', function() {

            imageInput.value = '';

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            imagePreview.src = '';
            previewContainer.classList.add('hidden');

        });
    </script>

@endsection
