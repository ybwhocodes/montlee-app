<?php

namespace App\Repositories\Eloquent;

use App\Models\Pond;
use App\Repositories\Contracts\PondRepositoryInterface;

class PondRepository extends BaseRepository implements PondRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(new Pond);
    }

    public function findByCode(string $code): ?Pond
    {
        return $this->model->where('code', $code)->first();
    }

    public function getActivePonds()
    {
        return $this->model->where('status', 'ACTIVE')->get();
    }

    public function getEmptyPonds()
    {
        return $this->model->where('status', 'EMPTY')->get();
    }

    public function getNextCode(): string
    {
        $codes = $this->model->withTrashed()
            ->where('code', 'like', 'PD-%')
            ->pluck('code');

        $maxNumber = 0;
        foreach ($codes as $code) {
            $number = (int) substr($code, 3);
            if ($number > $maxNumber) {
                $maxNumber = $number;
            }
        }

        return 'PD-' . str_pad($maxNumber + 1, 3, '0', STR_PAD_LEFT);
    }
}
