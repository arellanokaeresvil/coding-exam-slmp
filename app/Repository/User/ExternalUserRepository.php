<?php

namespace App\Repository\User;

use App\Models\ExternalUser;
use App\Repository\Base\BaseRepository;
use App\Repository\User\ExternalUserRepositoryInterface;

class ExternalUserRepository extends BaseRepository implements ExternalUserRepositoryInterface
{

    public function __construct(ExternalUser $model)
    {
        parent::__construct($model);
    }

}
