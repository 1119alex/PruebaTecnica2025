<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Post::with('user');

        if ($request->filled('q')) {
            $search = $request->get('q');
            $query->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('content', 'LIKE', "%{$search}%");
        }

        $status = $request->get('status', 'all');
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $posts = $query->orderBy('published_at', 'desc')
                      ->orderBy('created_at', 'desc')
                      ->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $validated = $request->validated();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        Post::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'published_at' => $validated['published_at'],
            'is_active' => $request->boolean('is_active', true)
        ]);

        return redirect()->route('admin.posts.index')
                        ->with('success', 'Post creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            if ($post->image_path) {
                Storage::disk('public')->delete($post->image_path);
            }
            
            $imagePath = $request->file('image')->store('posts', 'public');
            $post->image_path = $imagePath;
        }

        $post->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'content' => $validated['content'],
            'published_at' => $validated['published_at'],
            'is_active' => $request->boolean('is_active', true)
        ]);

        return redirect()->route('admin.posts.index')
                        ->with('success', 'Post actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage (Soft Delete).
     */
    public function destroy(Post $post)
    {
        $post->delete();
        
        return redirect()->route('admin.posts.index')
                        ->with('success', 'Post eliminado exitosamente.');
    }

    /**
     * Display trashed posts.
     */
    public function trashed()
    {
        $posts = Post::onlyTrashed()
                    ->with('user')
                    ->orderBy('deleted_at', 'desc')
                    ->paginate(10);

        return view('admin.posts.trashed', compact('posts'));
    }

    /**
     * Restore a trashed post.
     */
    public function restore($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();

        return redirect()->route('admin.posts.trashed')
                        ->with('success', 'Post restaurado exitosamente.');
    }

    /**
     * Permanently delete a post.
     */
    public function forceDelete($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }
        
        $post->forceDelete();

        return redirect()->route('admin.posts.trashed')
                        ->with('success', 'Post eliminado permanentemente.');
    }

    /**
     * Toggle active status via AJAX.
     */
    public function toggleActive(Post $post)
    {
        $post->is_active = !$post->is_active;
        $post->save();

        return response()->json([
            'success' => true,
            'is_active' => $post->is_active,
            'message' => 'Estado actualizado exitosamente.'
        ]);
    }
}