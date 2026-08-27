<?php

namespace App\Repositories\Contracts;

interface ActivityLogRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateWithFilters(array $filters, int $perPage = 15);

    public function getModuleOptions(): array;

    public function getActionOptions(): array;
}
