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
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:5120'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('threads', 'public');
        }

        Thread::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'author_id' => Auth::id(),
            'image' => $imagePath,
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
        if (!Auth::user()->isAdmin()) {
            return back()->with('error', 'Hanya admin yang dapat menghapus thread.');
        }

        $thread->delete();
        return redirect()->route('threads.index')->with('success', 'Thread berhasil dihapus!');
    }

    /**
     * Delete comment (user bisa hapus sendiri, admin bisa hapus siapa saja)
     */
    public function destroyComment(Comment $comment)
    {
        // User bisa menghapus komentar mereka sendiri, atau admin bisa menghapus siapa saja
        if (!Auth::user()->isAdmin() && Auth::id() !== $comment->author_id) {
            return back()->with('error', 'Anda hanya bisa menghapus komentar Anda sendiri.');
        }

        $thread = $comment->thread;
        $comment->delete();
        return redirect()->route('threads.show', $thread)->with('success', 'Komentar berhasil dihapus!');
    }
}
