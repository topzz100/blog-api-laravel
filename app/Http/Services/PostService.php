<?php

namespace App\Http\Services;

use App\Http\Resources\Api\V1\PostResource;
use App\Models\Post;

class PostService
{
    public function createPost(array $data)
    {

        $post = Post::create($data);

        return $post;
    }

    public function getAllPosts()
    {
        $posts = Post::latest()->paginate(10);

        return PostResource::collection($posts);
    }

    public function getPostById($id)
    {
        $post = Post::findOrFail($id);

        return new PostResource($post);
    }

    public function updatePost(Post $post, array $data)
    {
        $post->update($data);

        return new PostResource($post);
    }

    public function deletePost(Post $post)
    {
        $post->delete();
    }
}
