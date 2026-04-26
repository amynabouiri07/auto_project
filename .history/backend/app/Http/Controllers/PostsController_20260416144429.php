<?php

namespace App\Http\Controllers;

use App\Models\posts;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(posts::all());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
    ]);

    $post = posts::create($validated);
    return response()->json($post, 201);
}

    /**
     * Display the specified resource.
     */
    public function show($id)
{
    $post = posts::findOrFail($id);
    return response()->json($post);
}

    /**
     * Show the form for editing the specified resource.
     */
   public function update(Request $request, $id)
{
    $post = posts::findOrFail($id);
    $post->update($request->all());
    return response()->json($post);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, posts $posts)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(posts $posts)
    {
        //
    }
}



