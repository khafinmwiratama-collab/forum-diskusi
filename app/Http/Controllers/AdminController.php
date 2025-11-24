<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_threads' => Thread::count(),
            'total_comments' => Comment::count(),
            'recent_threads' => Thread::with('author')->latest()->limit(5)->get(),
            'recent_comments' => Comment::with(['author', 'thread'])->latest()->limit(5)->get(),
        ];

        return view('admin.index', $stats);
    }

    /**
     * Show threads management
     */
    public function threadsManagement()
    {
        $threads = Thread::with('author')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.threads', compact('threads'));
    }

    /**
     * Delete thread (admin tool)
     */
    public function deleteThread(Thread $thread)
    {
        $thread->delete();
        return back()->with('success', 'Thread berhasil dihapus!');
    }

    /**
     * Show comments management
     */
    public function commentsManagement()
    {
        $comments = Comment::with(['author', 'thread'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.comments', compact('comments'));
    }

    /**
     * Delete comment (admin tool)
     */
    public function deleteComment(Comment $comment)
    {
        $thread = $comment->thread;
        $comment->delete();
        return back()->with('success', 'Komentar berhasil dihapus!');
    }

    /**
     * Show users management
     */
    public function usersManagement()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users', compact('users'));
    }

    /**
     * Change user role
     */
    public function changeRole(Request $request, User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengubah role diri sendiri!');
        }

        $validated = $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);

        $user->update(['role' => $validated['role']]);
        return back()->with('success', 'Role pengguna berhasil diubah!');
    }

    /**
     * Delete user
     */
    public function deleteUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun diri sendiri!');
        }

        // Delete user's threads and comments
        Thread::where('author_id', $user->id)->delete();
        Comment::where('author_id', $user->id)->delete();
        
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus!');
    }

    /**
     * Block/Unblock user
     */
    public function blockUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat memblokir akun diri sendiri!');
        }

        $user->update(['is_blocked' => !$user->is_blocked]);
        
        $message = $user->is_blocked ? 'Pengguna berhasil diblokir!' : 'Pengguna berhasil diunblokir!';
        return back()->with('success', $message);
    }
}
