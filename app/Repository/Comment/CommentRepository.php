<?php

namespace App\Repository\Comment;

use App\Models\Comment;
use App\Repository\Base\BaseRepository;

class CommentRepository extends BaseRepository implements CommentRepositoryInterface
{

    public function __construct(Comment $model)
    {
        parent::__construct($model);
    }

}
