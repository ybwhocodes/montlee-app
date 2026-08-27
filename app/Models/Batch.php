<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Batch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'seed_date',
        'total_seed',
        'fish_type',
        'seed_size',
        'supplier',
        'seed_price',
        'status',
        'notes',
    ];

    protected $casts = [
        'seed_date'  => 'date',
        'total_seed' => 'integer',
        'seed_price' => 'decimal:2',
    ];

    public function ponds(): BelongsToMany
    {
        return $this->belongsToMany(Pond::class, 'batch_ponds')
            ->withPivot(['seed_qty', 'status'])
            ->withTimestamps();
    }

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

    public function operationalCosts(): HasMany
    {
        return $this->hasMany(OperationalCost::class);
    }
}
