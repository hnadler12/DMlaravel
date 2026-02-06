<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    public function create()
    {
        if (!session()->has('user')) {
            return redirect('/')->with('error', 'Vous devez être connecté pour créer un article.');
        }

        return view('articles.create');
    }

    public function store(Request $request)
    {
        if (!session()->has('user')) {
            return redirect('/')->with('error', 'Vous devez être connecté.');
        }

        $request->validate([
            'title' => 'required|min:3',
            'content' => 'required|min:5'
        ]);

        $user = session('user');

        Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => $user->id
        ]);

        return redirect('/dashboard')->with('success', 'Article créé avec succès !');
    }
}
