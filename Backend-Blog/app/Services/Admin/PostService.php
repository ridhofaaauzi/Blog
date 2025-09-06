<?php

namespace App\Services\Admin;

use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostService
{

    public function index()
    {
        return Post::with(['user', 'categories'])->latest()->paginate(10);
    }

    public function show(Post $post)
    {
        return $post->load(['user', 'categories', 'comments']);
    }

    public function store($user, $data)
    {
        $data['user_id'] = $user->id;
        $data['slug'] = Str::slug($data['title']);

        if (isset($data['thumbnail']) && $data['thumbnail'] instanceof \Illuminate\Http\UploadedFile) {
            $path = $data['thumbnail']->store('thumbnails', 'public');
            $data['thumbnail'] = $path;
        }

        $post = Post::create($data);

        if (isset($data['categories'])) {
            $post->categories()->sync($data['categories']);
        }

        return $post;
    }

    public function update(Post $post, $data)
    {
        if (isset($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if (isset($data['thumbnail']) && $data['thumbnail'] instanceof \Illuminate\Http\UploadedFile) {
            if ($post->thumbnail && Storage::disk('public')->exists($post->thumbnail)) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            $path = $data['thumbnail']->store('thumbnails', 'public');
            $data['thumbnail'] = $path;
        }

        if (!empty($data['remove_thumbnail']) && $data['remove_thumbnail'] == true) {
            if ($post->thumbnail && Storage::disk('public')->exists($post->thumbnail)) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            $data['thumbnail'] = null;
        }

        unset($data['remove_thumbnail']);

        $post->update($data);

        if (isset($data['categories'])) {
            $post->categories()->sync($data['categories']);
        }

        return $post;
    }

    public function delete(Post $post)
    {
        if ($post->thumbnail && Storage::disk('public')->exists($post->thumbnail)) {
            Storage::disk('public')->delete($post->thumbnail);
        }
        return $post->delete();
    }
}
