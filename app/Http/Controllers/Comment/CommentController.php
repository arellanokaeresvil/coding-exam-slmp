<?php

namespace App\Http\Controllers\Comment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\CommentRequest;
use App\Repository\Comment\CommentRepositoryInterface;
use App\Services\Utils\ResponseServiceInterface;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    private $responseService;
    private $commentRepository;

    private $name = "Comment";

    public function __construct( ResponseServiceInterface $responseService, CommentRepositoryInterface $commentRepository ){
        $this->commentRepository = $commentRepository;
        $this->responseService = $responseService;
    }

    public function store(CommentRequest $request)
    {
        $result = $this->commentRepository->create($request->validated());
        if (is_string($result)) {
            return $this->responseService->rejectResponse($result, []);
        }
        return $this->responseService->storeResponse($this->name, $result);
    }
}
