<?php

namespace App\Domains\API\Services;

use App\Domains\API\Repositories\Contracts\ApiKeyRepositoryInterface;

class ApiKeyService
{
    protected ApiKeyRepositoryInterface $apiKeyRepository;

    public function __construct(ApiKeyRepositoryInterface $apiKeyRepository)
    {
        $this->apiKeyRepository = $apiKeyRepository;
    }

    public function createKey(array $data)
    {
        return $this->apiKeyRepository->create($data);
    }

    public function revokeKey(string $key)
    {
        return $this->apiKeyRepository->revokeKey($key);
    }

    public function getKey(string $key)
    {
        return $this->apiKeyRepository->findByKey($key);
    }
}
