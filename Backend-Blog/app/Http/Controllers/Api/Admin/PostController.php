<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Models\Post;
use App\Services\Admin\PostService;
use Exception;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function index()
    {
        try {
            $posts = $this->postService->index();
            return response()->json([
                'success' => true,
                'data' => $posts
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data post',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function show(Post $post)
    {
        try {
            $post = $this->postService->show($post);
            return response()->json([
                'success' => true,
                'data' => $post
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data post',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function store(StorePostRequest $request)
    {
        try {
            $post = $this->postService->store($request->user(), $request->validated());
            return response()->json([
                'success' => true,
                'data' => $post
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Gagal membuat data post',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        try {
            $post = $this->postService->update($post, $request->validated());
            return response()->json([
                'success' => true,
                'data' => $post
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Gagal mengupdate data post',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Post $post)
    {
        try {
            $this->postService->delete($post);
            return response()->json([
                'success' => true,
                'message' => 'Post deleted'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus data post',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
