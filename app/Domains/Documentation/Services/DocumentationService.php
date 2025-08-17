<?php

namespace App\Domains\Documentation\Services;

use App\Domains\Documentation\Repositories\Contracts\DocumentationRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class DocumentationService
{
    protected DocumentationRepositoryInterface $documentationRepository;

    public function __construct(DocumentationRepositoryInterface $documentationRepository)
    {
        $this->documentationRepository = $documentationRepository;
    }

    public function getAllDocs()
    {
        return Cache::remember('all_docs', 3600, function () {
            return $this->documentationRepository->all();
        });
    }

    public function getDocBySlug(string $slug)
    {
        return $this->documentationRepository->findBySlug($slug);
    }

    public function createDoc(array $data)
    {
        return $this->documentationRepository->create($data);
    }
}
