<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function postIndex(Request $request)
    {
        $search = $request->input('search');

$posts = Post::query()
    ->when($search, function ($query, $search) {
        $query->where('title', 'like', "%{$search}%")
              ->orWhere('content', 'like', "%{$search}%");
    })
    ->get()
    ->map(function ($post) {
        return [
            'id' => encrypt($post->id),
            'title' => $post->title,
            'content' => $post->content,
        ];
    });

return Inertia::render('Post/Index', [
    'posts' => $posts,
    'filters' => ['search' => $search],
]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function postCreate()
    {
        return Inertia::render('Post/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function postStore(StorePostRequest $request)
    {
        $val = $request->validated();
        Post::create($val);

        return redirect()->route('post.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function postEdit($id)
    {
        $decryptedPostId = decrypt($id);
        $post = Post::findOrFail($decryptedPostId);

        return Inertia::render('Post/Edit', [
            'post' => [
                'id' => encrypt($post->id),
                'title' => $post->title,
                'content' => $post->content,
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function postUpdate(UpdatePostRequest $request, $id)
    {
        $decryptedPostId = decrypt($id);
        $val = $request->validated();

        $post = Post::findOrFail($decryptedPostId);
        $post->update($val);

        return redirect()->route('post.index')->with('success', 'Udated Post Successfully !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function postDelete($id)
    {
        $decryptedPostId = decrypt($id);
        $deletePost = Post::findOrFail($decryptedPostId);
        $deletePost->delete();

        return redirect()->back()->with('success', 'Deleted Post Successfully!');
    }
}
