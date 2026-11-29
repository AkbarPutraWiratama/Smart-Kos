<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StorePostRequest;
use App\Models\Location;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\PostTarget;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Show the trash (soft-deleted announcements authored by this staff).
     */
    public function index(): View
    {
        $trashedPosts = Post::onlyTrashed()
            ->with(['author', 'targets.location', 'targets.room'])
            ->where('author_id', Auth::id())
            ->orderByDesc('deleted_at')
            ->paginate(20);

        return view('staff.posts.index', [
            'trashedPosts' => $trashedPosts,
        ]);
    }

    /**
     * Show the dedicated form for creating a new announcement.
     */
    public function create(): View
    {
        $locations = Location::where('status', 'active')->orderBy('name')->get();
        $allRooms = Room::with('location')
            ->where('status', 'active')
            ->orderBy('room_number')
            ->get();

        return view('staff.posts.create', [
            'locations' => $locations,
            'allRooms'  => $allRooms,
        ]);
    }

    /**
     * Store a newly created announcement post by staff.
     */
    public function store(StorePostRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $post = Post::create([
            'author_id'    => Auth::id(),
            'title'        => $validated['title'],
            'content'      => $validated['content'],
            'image_path'   => null,
            'status'       => 'published',
            'published_at' => now(),
            'expires_at'   => $validated['expires_at'] ?? null,
        ]);

        // Handle multiple images (new multi-upload)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('posts', 'public');
                PostImage::create([
                    'post_id' => $post->id,
                    'path'    => $path,
                    'order'   => $index,
                ]);
            }
        }

        // Legacy single-image backward compat
        if ($request->hasFile('image') && ! $request->hasFile('images')) {
            $post->update(['image_path' => $request->file('image')->store('posts', 'public')]);
        }

        $targetType = $validated['target_type'];
        $locationId = in_array($targetType, ['location', 'room']) ? $validated['location_id'] : null;
        $roomId     = ($targetType === 'room') ? $validated['room_id'] : null;

        PostTarget::create([
            'post_id'     => $post->id,
            'target_type' => $targetType,
            'location_id' => $locationId,
            'room_id'     => $roomId,
        ]);

        return redirect()->route('staff.dashboard')
            ->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    /**
     * Update an existing announcement post authored by this staff.
     */
    public function update(Request $request, Post $post): RedirectResponse
    {
        // Only author or admin may update
        if ($post->author_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki hak untuk mengedit pengumuman ini.');
        }

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'content'     => ['required', 'string'],
            'target_type' => ['required', 'in:all,location,room'],
            'location_id' => ['nullable', 'required_if:target_type,location,room', 'exists:locations,id'],
            'room_id'     => ['nullable', 'required_if:target_type,room', 'exists:rooms,id'],
            'expires_at'       => ['nullable', 'date'],
            'images'           => ['nullable', 'array', 'max:10'],
            'images.*'         => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'remove_image_ids' => ['nullable', 'array'],
            'remove_image_ids.*' => ['integer'],
        ]);

        $post->update([
            'title'      => $validated['title'],
            'content'    => $validated['content'],
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        // Remove selected existing images if requested
        if (! empty($validated['remove_image_ids'])) {
            $imagesToRemove = $post->images()->whereIn('id', $validated['remove_image_ids'])->get();
            foreach ($imagesToRemove as $img) {
                if (Storage::disk('public')->exists($img->path)) {
                    Storage::disk('public')->delete($img->path);
                }
                $img->delete();
            }
        }

        // Append new images if provided
        if ($request->hasFile('images')) {
            $existingCount = $post->images()->count();
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('posts', 'public');
                PostImage::create([
                    'post_id' => $post->id,
                    'path'    => $path,
                    'order'   => $existingCount + $index,
                ]);
            }
        }

        // Sync the single PostTarget
        $target     = $post->targets()->first();
        $targetType = $validated['target_type'];
        $locationId = in_array($targetType, ['location', 'room']) ? ($validated['location_id'] ?? null) : null;
        $roomId     = ($targetType === 'room') ? ($validated['room_id'] ?? null) : null;

        if ($target) {
            $target->update([
                'target_type' => $targetType,
                'location_id' => $locationId,
                'room_id'     => $roomId,
            ]);
        } else {
            PostTarget::create([
                'post_id'     => $post->id,
                'target_type' => $targetType,
                'location_id' => $locationId,
                'room_id'     => $roomId,
            ]);
        }

        return redirect()->route('staff.dashboard')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Immediately delete a single image belonging to a post.
     */
    public function destroyImage(Request $request, Post $post, PostImage $image)
    {
        if ($post->author_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki hak untuk menghapus foto pengumuman ini.');
        }

        abort_unless($image->post_id === $post->id, 404);

        if (Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }
        $image->delete();

        if ($request->expectsJson()) {
            return response()->json(['deleted' => true]);
        }

        return redirect()->back()->with('success', 'Foto pengumuman berhasil dihapus.');
    }

    /**
     * Immediately bulk-delete selected images belonging to a post.
     */
    public function bulkDestroyImages(Request $request, Post $post)
    {
        if ($post->author_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki hak untuk menghapus foto pengumuman ini.');
        }

        $validated = $request->validate([
            'image_ids'   => ['required', 'array', 'min:1'],
            'image_ids.*' => ['integer'],
        ]);

        $images = $post->images()->whereIn('id', $validated['image_ids'])->get();
        $deletedIds = [];

        foreach ($images as $image) {
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }
            $deletedIds[] = $image->id;
            $image->delete();
        }

        if ($request->expectsJson()) {
            return response()->json(['deleted_ids' => $deletedIds]);
        }

        return redirect()->back()->with('success', count($deletedIds) . ' foto pengumuman berhasil dihapus.');
    }

    /**
     * Soft-delete an announcement (moves to trash).
     */
    public function destroy(Post $post): RedirectResponse
    {
        if ($post->author_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki hak untuk menghapus pengumuman ini.');
        }

        // Soft delete — images kept until permanently destroyed
        $post->delete();

        return redirect()->back()
            ->with('success', 'Pengumuman dipindahkan ke riwayat.');
    }

    /**
     * Permanently delete a single trashed post.
     */
    public function forceDestroy(int $id): RedirectResponse
    {
        $post = Post::onlyTrashed()->where('id', $id)
            ->where('author_id', Auth::id())
            ->firstOrFail();

        // Delete legacy single image
        if ($post->image_path && Storage::disk('public')->exists($post->image_path)) {
            Storage::disk('public')->delete($post->image_path);
        }

        // Delete all gallery images
        foreach ($post->images as $image) {
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }
        }

        $post->forceDelete();

        return redirect()->route('staff.posts.index')
            ->with('success', 'Pengumuman berhasil dihapus permanen.');
    }

    /**
     * Permanently delete ALL trashed posts authored by this staff.
     */
    public function destroyAll(): RedirectResponse
    {
        $trashedPosts = Post::onlyTrashed()->where('author_id', Auth::id())->with('images')->get();

        foreach ($trashedPosts as $post) {
            if ($post->image_path && Storage::disk('public')->exists($post->image_path)) {
                Storage::disk('public')->delete($post->image_path);
            }
            foreach ($post->images as $image) {
                if (Storage::disk('public')->exists($image->path)) {
                    Storage::disk('public')->delete($image->path);
                }
            }
            $post->forceDelete();
        }

        return redirect()->route('staff.posts.index')
            ->with('success', 'Semua riwayat pengumuman berhasil dihapus permanen.');
    }
}
