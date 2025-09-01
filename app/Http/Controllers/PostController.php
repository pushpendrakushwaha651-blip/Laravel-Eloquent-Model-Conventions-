<?php

namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\Post;


use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */

        //
        // Fetch all posts
public function index()
{
    $posts = Post::with('student')->get();

    $output = "<h1>All Posts with Student Info</h1>";

    foreach ($posts as $post) {
        $output .= "<h2>{$post->title}</h2>";
        $output .= "<p><strong>Student:</strong> {$post->student->name} ({$post->student->email})</p>";

        $output .= "<p>{$post->description}</p>";
        $output .= "<hr>";
    }

    return $output; // Directly returns as HTML (no view file needed)
}


    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
