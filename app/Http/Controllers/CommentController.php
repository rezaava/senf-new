<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Organ;
use App\Models\OrganService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'text' => 'required|string',
            'score' => 'required|integer|min:1|max:5',
            'commentable_type' => 'required|in:' . Organ::class . ',' . OrganService::class,
            'commentable_id' => 'required|integer',
        ]);

        
        $type = $request->commentable_type;
        if (! $type::where('id', $request->commentable_id)->exists()) {
            return response()->json(['status' => 'error', 'message' => 'مورد نظر یافت نشد'], 422);
        }

        $comment = new Comment();
        $comment->name = Auth::user()->name ?? 'بدون نام';
        $comment->text = $request->text;
        $comment->score = $request->score;
        $comment->user_id = Auth::user()->id;
        $comment->commentable_type = $type;
        $comment->commentable_id = $request->commentable_id;
        $comment->is_approved = false;
        $comment->save();

        return response()->json(['status' => 'ok']);
    }

    public function index()
    {
        $organ_comments = Comment::where('commentable_type', Organ::class)->count();
        $service_comments = Comment::where('commentable_type', OrganService::class)->count();

        return view('dashboard.comment.index', compact('organ_comments', 'service_comments'));
    }

    public function organs()
    {
        $comments = Comment::with(['user', 'commentable'])
            ->where('commentable_type', Organ::class)
            ->latest()
            ->paginate(20);

        return view('dashboard.comment.organs', compact('comments'));
    }

    public function services()
    {
        $comments = Comment::with(['user', 'commentable.organ', 'commentable.service'])
            ->where('commentable_type', OrganService::class)
            ->latest()
            ->paginate(20);

        return view('dashboard.comment.service', compact('comments'));
    }

    public function index2()
    {
        $comments = Comment::orderBy('created_at', 'desc')->paginate(10);

        return view('dashboard.comments.index', compact('comments'));
    }

    public function approve(Comment $comment)
    {
        $comment->is_approved = true;
        $comment->save();

        return back()->with('success', 'نظر با موفقیت تایید شد.');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'نظر با موفقیت حذف شد.');
    }
}