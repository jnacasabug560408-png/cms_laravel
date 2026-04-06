<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Ipakita ang listahan ng lahat ng users (maliban sa sarili mo).
     */
    public function index()
    {
        // Security Check: Siguraduhin na Admin ang nakaka-access
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Access Denied: Admins Only.');
        }

        // Kunin lahat ng users maliban sa kasalukuyang naka-login na admin
        $users = User::where('id', '!=', Auth::id())->get();

        return view('admin.users', compact('users'));
    }

    /**
     * I-update ang role ng isang user (Admin, Editor, Author, etc.)
     */
    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|string|in:admin,editor,author,content_creator,subscriber'
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'role' => $request->role
        ]);

        return back()->with('success', "Role for {$user->username} has been updated!");
    }

    /**
     * Burahin ang user sa system.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Huwag payagan na mabura ang sarili (Safety net)
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'User has been removed from the platform.');
    }
}