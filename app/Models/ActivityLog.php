<?php

namespace App\Models;

use App\Enums\ActivityActionEnum;
use App\Enums\ActivityModuleEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'module',
        'action',
        'reference_id',
        'payload',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getModuleEnum(): ?ActivityModuleEnum
    {
        return ActivityModuleEnum::tryFrom($this->module);
    }

    public function getActionEnum(): ?ActivityActionEnum
    {
        return ActivityActionEnum::tryFrom($this->action);
    }
}
