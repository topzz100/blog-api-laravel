<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StorePostRequest;
use App\Http\Requests\Api\V1\UpdatePostRequest;
use App\Http\Services\PostService;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function __construct(protected PostService $postService) {}

    //

    public function index()
    {
        $posts = $this->postService->getAllPosts();

        return response()->json([
            'message' => 'Post retrieved successfuly',
            'data' => $posts,
        ]);

    }

    public function show($id)
    {
        $data = $this->postService->getPostById($id);

        return response()->json([
            'message' => 'Success',
            'data' => $data,
        ]);
    }

    public function store(StorePostRequest $request)
    {
        // dd($request->validated());
        $user = Auth::user();
        $data = $this->postService->createPost([
            ...$request->validated(),
            'user_id' => $user->id,
        ]);

        return response()->json([
            'message' => 'Post created successfully',
            'data' => $data,
        ]);
    }

    public function update(UpdatePostRequest $request, $id)
    {
        $data = $this->postService->updatePost(Post::findOrFail($id), $request->validated());

        return response()->json([
            'message' => 'Post updated successfully',
            'data' => $data,
        ]);
    }

    public function destroy($id)
    {
        $this->postService->deletePost(Post::findOrFail($id));

        return response()->json([
            'message' => 'post deleted successfully',
        ]);
    }
}
