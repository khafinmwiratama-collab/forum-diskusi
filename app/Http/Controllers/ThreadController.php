<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThreadController extends Controller
{
    /**
     * Display list of threads
     */
    public function index()
    {
        $threads = Thread::with('author')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('threads.index', compact('threads'));
    }

    /**
     * Show create thread form
     */
    public function create()
    {
        return view('threads.create');
    }

    /**
     * Store new thread
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:10'],
        ]);

        Thread::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'author_id' => Auth::id(),
        ]);

        return redirect()->route('threads.index')->with('success', 'Thread berhasil dibuat!');
    }

    /**
     * Show thread detail
     */
    public function show(Thread $thread)
    {
        $thread->load('author', 'comments.author');
        return view('threads.show', compact('thread'));
    }

    /**
     * Store comment
     */
    public function storeComment(Request $request, Thread $thread)
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'min:1'],
        ]);

        Comment::create([
            'content' => $validated['content'],
            'author_id' => Auth::id(),
            'thread_id' => $thread->id,
        ]);

        return redirect()->route('threads.show', $thread)->with('success', 'Komentar berhasil ditambahkan!');
    }

    /**
     * Delete thread (admin only)
     */
    public function destroy(Thread $thread)
    {
        if (Auth::user()->isAdmin() || Auth::id() === $thread->author_id) {
            $thread->delete();
            return redirect()->route('threads.index')->with('success', 'Thread berhasil dihapus!');
        }

        return back()->with('error', 'Anda tidak memiliki izin untuk menghapus thread ini.');
    }

    /**
     * Delete comment (admin only)
     */
    public function destroyComment(Comment $comment)
    {
        if (Auth::user()->isAdmin() || Auth::id() === $comment->author_id) {
            $thread = $comment->thread;
            $comment->delete();
            return redirect()->route('threads.show', $thread)->with('success', 'Komentar berhasil dihapus!');
        }

        return back()->with('error', 'Anda tidak memiliki izin untuk menghapus komentar ini.');
    }
}
