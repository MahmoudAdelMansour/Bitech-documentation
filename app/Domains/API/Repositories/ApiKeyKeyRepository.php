<?php

namespace App\Domains\API\Repositories;

use App\Domains\API\Models\ApiKey;
use App\Domains\API\Repositories\Contracts\ApiKeyRepositoryInterface;
use App\Domains\Shared\Repositories\BaseRepository;

class ApiKeyKeyRepository extends BaseRepository implements ApiKeyRepositoryInterface
{
    public function __construct(ApiKey $model)
    {
        parent::__construct($model);
    }

    public function findByKey(string $key)
    {
        return $this->model->where('key', $key)->first();
    }

    public function revokeKey(string $key)
    {
        $apiKey = $this->findByKey($key);
        if ($apiKey) {
            $apiKey->update(['revoked' => true]);
            return $apiKey;
        }
        return null;
    }
}
