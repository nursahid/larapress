<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $query = BlogComment::with('blog')->latest();

        if ($request->string('status')->toString() === 'pending') {
            $query->where('is_active', false);
        } elseif ($request->string('status')->toString() === 'approved') {
            $query->where('is_active', true);
        }

        $comments = $query->paginate(20)->withQueryString();

        return view('admin.comments.index', compact('comments'));
    }

    public function toggle(BlogComment $comment): RedirectResponse
    {
        $comment->is_active = ! $comment->is_active;
        $comment->save();

        return back()->with('success', $comment->is_active ? 'Komentar disetujui.' : 'Komentar disembunyikan.');
    }

    public function destroy(BlogComment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Komentar dihapus.');
    }
}
