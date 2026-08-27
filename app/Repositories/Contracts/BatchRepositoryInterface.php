<?php

namespace App\Repositories\Contracts;

use App\Models\Batch;
use Illuminate\Database\Eloquent\Collection;

interface BatchRepositoryInterface extends BaseRepositoryInterface
{
    public function getNextCode(): string;

    public function getActiveBatches(): Collection;

    public function paginateWithPonds(int $perPage = 10);

    public function getActivePondAssignments(): Collection;
}
