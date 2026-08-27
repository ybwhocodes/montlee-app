<?php

namespace App\Repositories\Contracts;

interface HarvestRepositoryInterface extends BaseRepositoryInterface
{
    public function getNextCode(): string;

    public function paginateWithRelations(int $perPage = 10, array $filters = []);
}
