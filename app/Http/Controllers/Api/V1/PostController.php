<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $data = Post::all();
        // Select specific fields to return
        // $post = Post::select('id', 'title', 'content', 'user_id')->get();
        // $post = Post::all(['id', 'title', 'content']);

        $user = request()->user();
        $post = $user->posts()->paginate();
        return PostResource::collection($post);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $data['user_id'] = $request->user()->id;

        $post = Post::create($data);

        return new PostResource($post);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        // $data = Post::findOrFail($id);
        abort_if($post->user_id !== Auth::id(), 403, 'Unauthorized access to this post');
        return new PostResource($post);
    }
 
    /**
     * Update the specified resource in storage.
     */
    public function update(StorePostRequest $request, Post $post)
    {

        
        abort_if($post->user_id !== Auth::id(), 403, 'Unauthorized access to this post');
        
        $data = $request->validated();
        
        $post->update($data);

        return new PostResource($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        abort_if($post->user_id !== Auth::id(), 403, 'Unauthorized access to this post');
        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
        ]);
    }
}
