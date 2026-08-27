<?php

namespace App\Repositories\Contracts;

use App\Models\Pond;

interface PondRepositoryInterface extends BaseRepositoryInterface
{
    public function findByCode(string $code): ?Pond;

    public function getActivePonds();

    public function getEmptyPonds();

    public function getNextCode(): string;
}
