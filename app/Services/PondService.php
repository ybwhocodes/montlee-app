<?php

namespace App\Services;

use App\Models\Pond;
use App\Repositories\Contracts\PondRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PondService extends BaseService
{
    public function __construct(PondRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function findByCode(string $code): ?Pond
    {
        return $this->repository->findByCode($code);
    }

    public function getActivePonds(): Collection
    {
        return $this->repository->getActivePonds();
    }

    public function getEmptyPonds(): Collection
    {
        return $this->repository->getEmptyPonds();
    }

    public function generateCode(): string
    {
        return $this->repository->getNextCode();
    }

    public function create(array $data): Pond
    {
        if (empty($data['code'])) {
            $data['code'] = $this->generateCode();
        }

        return $this->repository->create($data);
    }
}
