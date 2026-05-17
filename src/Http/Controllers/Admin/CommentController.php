<?php

namespace Hexatex\LaravelComment\Http\Controllers\Admin;

use Hexatex\LaravelMisc\Controller;
use Hexatex\LaravelComment\Comment\Contracts\Comment;
use Hexatex\LaravelComment\Comment\Contracts\CommentService;
use Hexatex\LaravelComment\Comment\Requests\Admin\IndexRequest;
use Illuminate\Contracts\View\View;

class CommentController extends Controller
{
    protected $indexLoad = ['commentable', 'author'];
    protected $load = ['commentable', 'author'];

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    public function index(IndexRequest $request, ?Commentable $commentable = null): View
    {
        $comments = $this->commentService->index($request->validated());

        $this->indexLoad($comments);

        return view('admin.comment.index', compact('comments')); // Todo: need a view (vue)
    }

    public function show(Comment $comment): View
    {
        $this->load($comment);

        return view('admin.comment.show', compact('comment')); // Todo: need a view (vue)
    }
}
