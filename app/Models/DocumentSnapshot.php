<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class DocumentSnapshot extends Model
{
    public const PLACEMENT_MORPH = Placement::class;

    public const APPLICATION_MORPH = Application::class;

    protected $guarded = ['id'];

    protected $casts = [
        'data' => 'array',
    ];

    public function documentable(): MorphTo
    {
        return $this->morphTo();
    }
}
