<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    /**
     * Module 3: Create/Store Content
     * Module 4: Media Management (Image Upload)
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // Module 4 validation [cite: 23]
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            // Ini-store ang imahe sa 'uploads' folder sa loob ng public storage [cite: 25]
            $imagePath = $request->file('image')->store('uploads', 'public');
        }

        Content::create([
            'user_id' => Auth::id(), // Link to User Entity [cite: 41, 64]
            'title' => $request->title,
            'body' => $request->body,
            'category_id' => $request->category_id, // Link to Category Entity [cite: 47, 91]
            'image' => $imagePath // Link to Media logic [cite: 51]
        ]);

        return back()->with('success', 'Post published successfully with media!');
    }

    /**
     * Module 3: Display Content
     * Module 5: Include Comments
     */
    public function show($id)
    {
        // Kinukuha ang content kasama ang kategorya, user, at mga comments nito [cite: 45, 80]
        $content = Content::with(['category', 'user', 'comments.user'])->findOrFail($id);
        return view('content.show', compact('content'));
    }

    /**
     * Module 3: Edit Form
     */
    public function edit($id)
    {
        $content = Content::findOrFail($id);
        
        // Security: Tanging ang may-ari o Admin lang ang pwedeng mag-edit [cite: 16, 31]
        if (Auth::id() !== $content->user_id && Auth::user()->role !== 'admin') {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        $categories = Category::all();
        return view('content.edit', compact('content', 'categories'));
    }

    /**
     * Module 3: Update Content
     * Module 4: Update Media
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $content = Content::findOrFail($id);

        if ($request->hasFile('image')) {
            // Module 4: Burahin ang lumang imahe kung may bago [cite: 24]
            if ($content->image) {
                Storage::disk('public')->delete($content->image);
            }
            $content->image = $request->file('image')->store('uploads', 'public');
        }

        $content->update([
            'title' => $request->title,
            'body' => $request->body,
            'category_id' => $request->category_id,
            'image' => $content->image
        ]);

        return redirect('/dashboard')->with('success', 'Post Updated!');
    }

    /**
     * Module 3: Delete Content
     * Module 4: Delete Media
     */
    public function destroy($id)
    {
        $content = Content::findOrFail($id);
        
        // Security check base sa User-Module Mapping [cite: 30, 31]
        if (Auth::id() === $content->user_id || Auth::user()->role === 'admin') {
            
            // Module 4: Siguraduhing mabura ang media file sa storage [cite: 24]
            if ($content->image) {
                Storage::disk('public')->delete($content->image);
            }

            $content->delete();
            return back()->with('success', 'Post and associated media deleted.');
        }

        return back()->with('error', 'You do not have permission to delete this.');
    }

    /**
     * Module 5: Comment Management (Add-on logic)
     * Approve or delete comments base sa iyong documentation [cite: 27]
     */
    public function destroyComment($id)
    {
        $comment = Comment::findOrFail($id);

        // Ang Admin o ang may-ari ng post ang pwedeng mag-delete ng comment [cite: 16, 55]
        if (Auth::user()->role === 'admin' || Auth::id() === $comment->content->user_id) {
            $comment->delete();
            return back()->with('success', 'Comment removed.');
        }

        return back()->with('error', 'Unauthorized.');
    }
}