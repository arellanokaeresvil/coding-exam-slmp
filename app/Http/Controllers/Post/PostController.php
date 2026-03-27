<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\PostRequest;
use App\Http\Resources\Post\PostCollection;
use App\Http\Resources\Post\PostResource;
use App\Repository\Post\PostRepositoryInterface;
use App\Services\Utils\ResponseServiceInterface;
use Illuminate\Http\Request;

class PostController extends Controller
{
    private $responseService;
    private $postRepository;
    private $name = "Post";

    public function __construct( ResponseServiceInterface $responseService, PostRepositoryInterface $postRepository ){
        $this->postRepository = $postRepository;
        $this->responseService = $responseService;
    }

      public function index(Request $request)
    {
        $result = $this->postRepository->list($request->all());
        return $this->responseService->successResponse($this->name, new PostCollection( $result));
      
    }

     public function show($id)
    {
        $result = $this->postRepository->find($id);
        if (is_string($result)) {
            return $this->responseService->rejectResponse($result, []);
        }
        return $this->responseService->showResponse($this->name, new PostResource($result));
    }
    

    public function store(PostRequest $request)
    {
        $result = $this->postRepository->create($request->validated());
        if (is_string($result)) {
            return $this->responseService->rejectResponse($result, []);
        }
        return $this->responseService->storeResponse($this->name, new PostResource($result));
    }


    public function update(PostRequest $request, $id)
    {
        $result = $this->postRepository->update($id, $request->validated());
        if (is_string($result)) {
            return $this->responseService->rejectResponse($result, []);
        }
        return $this->responseService->updateResponse($this->name, new PostResource($result));
    }

    public function destroy($id)
    {
        $result = $this->postRepository->delete($id);
        if (is_string($result)) {
              return $this->responseService->rejectResponse($result, []);
        } 
         return $this->responseService->deleteResponse($this->name);
        
    }

    public function restore($id)
    {
        $result = $this->postRepository->restore($id);
        if (is_string($result)) {
            return $this->responseService->rejectResponse($result, []);
        }
        return $this->responseService->restoreResponse($this->name);
    }
}
