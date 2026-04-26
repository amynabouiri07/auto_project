<?php
use App\Models\posts;
use Illuminate\Http\Request;

public function index()
{
    return response()->json(Post::all());
}

public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
    ]);

    $post = Post::create($validated);
    return response()->json($post, 201);
}

public function show($id)
{
    $post = Post::findOrFail($id);
    return response()->json($post);
}

public function update(Request $request, $id)
{
    $post = Post::findOrFail($id);
    $post->update($request->all());
    return response()->json($post);
}

public function destroy($id)
{
    Post::destroy($id);
    return response()->json(['message' => 'Post deleted']);
}
