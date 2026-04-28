<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(5);
        return response()->json($posts, 200);
    }
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'photo_video'    => 'required|string',
        'caption'        => 'required|string',
        'tagline'        => 'required|in:Senang,Sedih,Marah,Biasa,Kecewa',
        'tag_kategori'   => 'required|string',
        'tag_location'   => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 400);
    }

    $post = Post::create($validator->validated());

    return response()->json([
        'pesan' => 'Kiriman berhasil dibuat',
        'data'  => $post
    ], 201);
}

    public function show($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(["pesan" => "Kiriman tidak ditemukan"], 404);
        }

        return response()->json($post, 200);
    }

    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(["pesan" => "Kiriman tidak ditemukan"], 404);
        }

        $post->update($request->all());

        return response()->json([
            'pesan' => 'Kiriman berhasil diperbarui',
            'data'  => $post
        ], 200);
    }

    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(["pesan" => "Kiriman tidak ditemukan"], 404);
        }

        $post->delete();

        return response()->json([
            'pesan' => 'Kiriman berhasil dihapus'
        ], 200);
    }
}