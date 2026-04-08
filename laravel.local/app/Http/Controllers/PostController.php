<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    protected $fillable = ['title', 'content'];
    // Показывает список всех постов
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    // Показывает одну статью по ID
    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }

    // Форма для создания новой статьи
    public function create()
    {
                $links = [
            [
                'href' => 'https://obscure-space-zebra-x5w4vgq7r4pqf6pjx-8000.app.github.dev/posts'
            ]
            ];
        return view('posts.create',['links' => $links]);
    }

    // Обработка формы создания и сохранение новой статьи
    public function store(Request $request)
    {
            $links = [
            [
                'href' => 'https://obscure-space-zebra-x5w4vgq7r4pqf6pjx-8000.app.github.dev/posts'
            ]
            ];
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        Post::create($request->all());

        return view('posts.index',['links' => $links]);
    }

    // Форма для редактирования статьи
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    // Обновление статьи
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        $post->update($request->all());

        return redirect()->route('posts.show', $post->id);
    }

    // Удаление статьи
    public function destroy($id)
    {
        Post::destroy($id);
        return redirect()->route('posts.index');
    }
}
