<?php

namespace App\Http\Resources\Post;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
      return [
            'id' => $this->id,
            'external_id' => $this->external_id,
            'external_user' => $this->user,
            'title' => $this->title,
            'body' => $this->body,
            'comments' => $this->comments,
            'created_at' => $this->created_at

        ];
    }
}
