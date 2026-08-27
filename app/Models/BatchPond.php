<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BatchPond extends Model
{
    protected $fillable = [
        'batch_id',
        'pond_id',
        'seed_qty',
        'status',
    ];

    protected $casts = [
        'seed_qty' => 'integer',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function pond(): BelongsTo
    {
        return $this->belongsTo(Pond::class);
    }
}
