<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'content_id' => 'required|exists:contents,id',
            'comment_text' => 'required|max:500'
        ]);

        Comment::create([
            'user_id' => Auth::id(),
            'content_id' => $request->content_id,
            'comment_text' => $request->comment_text
        ]);

        return back()->with('success', 'Comment added!');
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        
        // Rule: Admin, Owner ng Post, o Owner ng Comment lang ang pwedeng mag-delete
        if (Auth::user()->role === 'admin' || Auth::id() === $comment->user_id || Auth::id() === $comment->content->user_id) {
            $comment->delete();
            return back()->with('success', 'Comment deleted.');
        }

        return back()->with('error', 'Unauthorized.');
    }
}