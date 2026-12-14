<?php

declare(strict_types=1);

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $comments = Comment::query()
            ->with('article:id,title,slug')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('author_name', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            })
            ->when($status !== '', function ($query) use ($status): void {
                $query->where('is_approved', $status === 'approved');
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('panel.comments.index', [
            'comments' => $comments,
            'search' => $search,
            'status' => $status,
            'kpis' => [
                'total' => Comment::query()->count(),
                'approved' => Comment::query()->where('is_approved', true)->count(),
                'pending' => Comment::query()->where('is_approved', false)->count(),
                'today' => Comment::query()->whereDate('created_at', today())->count(),
            ],
        ]);
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:800'],
        ]);

        $comment->update($data);

        return back()->with('success', 'Comment updated.');
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $comment->update(['is_approved' => true]);

        return back()->with('success', 'Comment approved and visible on article.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}
