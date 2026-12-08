<?php

namespace App\Models;

use App\Enums\AnnouncementAudience;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['title', 'body', 'audience', 'is_published', 'starts_on', 'ends_on'];

    protected $casts = [
        'audience' => AnnouncementAudience::class,
        'is_published' => 'boolean',
        'starts_on' => 'immutable_date',
        'ends_on' => 'immutable_date',
    ];
}
