<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface FeedingRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateWithRelations(int $perPage = 10, array $filters = []);

    public function getTodayFeedings(): Collection;
}
