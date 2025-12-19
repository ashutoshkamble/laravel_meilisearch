<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Show the search form.
     */
    public function index()
    {
        return view('posts.search');
    }

    /**
     * Search posts using Meilisearch.
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        $posts = [];

        if ($query) {
            $posts = Post::search($query)->get();
        }

        return view('posts.search', [
            'posts' => $posts,
            'query' => $query,
        ]);
    }
}
