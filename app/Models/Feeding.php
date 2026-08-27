<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feeding extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'pond_id',
        'user_id',
        'feeding_date',
        'feeding_time',
        'session',
        'feed_qty_kg',
        'photo_url',
        'latitude',
        'longitude',
        'notes',
    ];

    protected $casts = [
        'feeding_date' => 'date',
        'feed_qty_kg'  => 'decimal:2',
        'latitude'     => 'decimal:8',
        'longitude'    => 'decimal:8',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function pond(): BelongsTo
    {
        return $this->belongsTo(Pond::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
