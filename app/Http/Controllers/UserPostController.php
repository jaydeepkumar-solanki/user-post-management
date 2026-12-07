<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class UserPostController extends Controller
{
    public function create()
    {
        return view('user.post');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'post_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $uploadedPublicId = null;

        try {
            $upload = cloudinary()->uploadApi()->upload(
                $request->file('image')->getRealPath(),
                ['folder' => 'user-post-management/posts']
            );

            $uploadedPublicId = $upload['public_id'];

            Post::create([
                'user_id' => Auth::id(),
                'post_title' => $validated['post_title'],
                'description' => $validated['description'] ?? null,
                'image' => $upload['secure_url'],
                'image_public_id' => $uploadedPublicId,
            ]);

            return redirect()
                ->route('dashboard.index')
                ->with('success', 'Post created successfully');
        } catch (Throwable $e) {
            if ($uploadedPublicId) {
                try {
                    cloudinary()->uploadApi()->destroy($uploadedPublicId);
                } catch (Throwable $cleanupError) {
                    Log::error('Cloudinary cleanup failed', [
                        'message' => $cleanupError->getMessage(),
                    ]);
                }
            }

            Log::error('Post creation failed', [
                'message' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to create post. Please try again.');
        }
    }

    public function edit($id)
    {
        $post = Post::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('user.postEdit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'post_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $post = Post::where('user_id', Auth::id())
            ->findOrFail($id);

        $newPublicId = null;
        $oldPublicId = $post->image_public_id;

        try {
            $imageUrl = $post->image;

            if ($request->hasFile('image')) {
                $upload = cloudinary()->uploadApi()->upload(
                    $request->file('image')->getRealPath(),
                    ['folder' => 'user-post-management/posts']
                );

                $newPublicId = $upload['public_id'];
                $imageUrl = $upload['secure_url'];
            }

            $post->update([
                'post_title' => $validated['post_title'],
                'description' => $validated['description'] ?? null,
                'image' => $imageUrl,
                'image_public_id' => $newPublicId ?? $oldPublicId,
            ]);

            // Delete the previous image only after the database update succeeds.
            if ($newPublicId && $oldPublicId) {
                try {
                    cloudinary()->uploadApi()->destroy($oldPublicId);
                } catch (Throwable $cleanupError) {
                    Log::error('Old Cloudinary image deletion failed', [
                        'public_id' => $oldPublicId,
                        'message' => $cleanupError->getMessage(),
                    ]);
                }
            }

            return redirect()
                ->route('dashboard.index')
                ->with('success', 'Post updated successfully');
        } catch (Throwable $e) {
            if ($newPublicId) {
                try {
                    cloudinary()->uploadApi()->destroy($newPublicId);
                } catch (Throwable $cleanupError) {
                    Log::error('New Cloudinary image cleanup failed', [
                        'message' => $cleanupError->getMessage(),
                    ]);
                }
            }

            Log::error('Post update failed', [
                'message' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update post. Please try again.');
        }
    }

    public function destroy($id)
    {
        $post = Post::where('user_id', Auth::id())
            ->findOrFail($id);

        try {
            $post->delete();

            if ($post->image_public_id) {
                try {
                    cloudinary()->uploadApi()->destroy($post->image_public_id);
                } catch (Throwable $cleanupError) {
                    Log::error('Cloudinary image deletion failed', [
                        'public_id' => $post->image_public_id,
                        'message' => $cleanupError->getMessage(),
                    ]);
                }
            }

            return back()->with('success', 'Post deleted successfully');
        } catch (Throwable $e) {
            Log::error('Post deletion failed', [
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Unable to delete post.');
        }
    }
}
