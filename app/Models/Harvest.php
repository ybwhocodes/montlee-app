<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Harvest extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'batch_id', 'pond_id', 'user_id', 'harvest_date', 'harvest_qty_kg', 'price_per_kg', 'total_sales', 'photo_url', 'photos', 'notes'];

    protected $casts = [
        'harvest_date' => 'date',
        'harvest_qty_kg' => 'decimal:2',
        'price_per_kg' => 'decimal:2',
        'total_sales' => 'decimal:2',
        'photos' => 'array',
    ];

    public function batch(): BelongsTo { return $this->belongsTo(Batch::class); }
    public function pond(): BelongsTo { return $this->belongsTo(Pond::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
