<?php

namespace Hexatex\LaravelComment\Http\Controllers\Web;

use Hexatex\LaravelMisc\Controller;
use Hexatex\LaravelComment\Comment\Contracts\Comment;
use Hexatex\LaravelComment\Comment\Contracts\CommentService;
use Hexatex\LaravelComment\Comment\Requests\Web\IndexRequest;
use Illuminate\Contracts\View\View;

class CommentController extends Controller
{
    protected $indexLoad = ['author'];
    protected $load = ['author'];

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    public function index(IndexRequest $request): View
    {
        $comments = $this->commentService->index($request->validated());

        $this->indexLoad($comments);

        return view('comment.index', compact('comments')); // Todo: need a view (vue)
    }

    public function show(Comment $comment): View
    {
        $this->load($comment);

        return view('comment.show', compact('comment')); // Todo: need a view (vue)
    }
}
