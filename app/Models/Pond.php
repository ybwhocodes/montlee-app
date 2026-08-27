<?php

namespace App\Models;

use Database\Factories\PondFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pond extends Model
{
    /** @use HasFactory<PondFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'location',
        'latitude',
        'longitude',
        'size',
        'capacity',
        'pond_type',
        'status',
        'notes',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'capacity' => 'integer',
    ];

    public function batchPonds(): HasMany
    {
        return $this->hasMany(BatchPond::class);
    }

    public function feedings(): HasMany
    {
        return $this->hasMany(Feeding::class);
    }

    public function mortalities(): HasMany
    {
        return $this->hasMany(Mortality::class);
    }

    public function pondConditions(): HasMany
    {
        return $this->hasMany(PondCondition::class);
    }

    public function harvests(): HasMany
    {
        return $this->hasMany(Harvest::class);
    }
}
