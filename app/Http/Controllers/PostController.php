<?php

namespace App\Http\Controllers;

use App\Contracts\PostRepositoryInterface;
use App\Services\PostService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function index()
    {
        $posts = $this->postService->getAll();

        if($posts->isEmpty())
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'Records not found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Posts successfully recovered..',
            'data'    => $posts
        ]);
    }

    public function show($id)
    {
        $post = $this->postService->find($id);

        if(!$post)
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Post successfully recovered.',
            'data'    => $post
        ]);
    }

    public function getByUser($userId)
    {
        $post = $this->postService->getByUser($userId);

        if($post->isEmpty())
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Post successfully recovered.',
            'data'    => $post
        ]);
    }

    public function create(Request $request)
    {
        $validate = $request->validate([
            'user_id' => 'required|exists:users,id',
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post = $this->postService->create($validate);

        return response()->json([
            'status'  => 'Success',
            'message' => 'Post created successfully.',
            'data'    => $post
        ]);
    }

    public function update(Request $request, $id)
    {
        $post = $this->postService->find($id);

        if(!$post)
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }
        
        $validate = $request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'title'   => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
        ]);

        $post->update($validate);

        return response()->json([
            'status'  => 'Success',
            'message' => 'Post updated successfully.',
            'data'    => $post
        ]);
    }

    public function delete($id)
    {
        $post = $this->postService->find($id);

        if(!$post)
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }

        $post->delete();

        return response()->json([
            'status'  => 'Success',
            'message' => 'Post deleted successfully.'
        ]);
    }
}
