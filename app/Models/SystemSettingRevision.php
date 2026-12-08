<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemSettingRevision extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'old_value' => 'json',
        'new_value' => 'json',
        'effective_at' => 'datetime',
        'applied_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function restoredFrom(): BelongsTo
    {
        return $this->belongsTo(self::class, 'restored_from_id');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereNull('applied_at')->whereNull('cancelled_at');
    }
}
