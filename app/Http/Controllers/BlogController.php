<?php

namespace App\Http\Controllers;

class BlogController extends Controller
{
    public function index()
    {
        return view('blog.index');
    }

    public function show(string $slug)
    {
        $post = config("blog.$slug");
        abort_unless($post, 404);

        return view('blog.show', compact('slug', 'post'));
    }
}
