<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::all();
        return view('comments.index', ['comments' => $comments]);
    }

    public function create()
    {
        return view('comments.create');
    }

    public function store(Request $request)
    {
        Comment::create([
            'content' => $request["content"]
        ]);

        return redirect('/comments');
    }

    public function destroy($id)
    {
        $comment = Comment::find($id);
        $comment->delete();
        return redirect('/comments');
    }
    public function edit($id)
    {
        $comments = Comment::find($id);
        return view('comments.edit', ['comments' => $comments]);
    }
    public function update(Request $request, $id)
    {
        $comment = Comment::find($id);
        $data = ['content' => $request->content];
        $comment->update($data);

        return redirect('/comments');
    }
    public function show($id)
    {
        $comments = Comment::find($id);
        return view('comments.show', ['comments' => $comments]);
    }
}
