<?php

namespace App\Services\Settings;

use App\Enums\AnnouncementAudience;
use App\Models\Announcement;
use App\Models\AuditLog;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AnnouncementManager
{
    public function available(): bool
    {
        return Schema::hasTable('announcements');
    }

    /** @return Collection<int, Announcement> */
    public function visibleTo(?User $viewer): Collection
    {
        if (! $this->available()) {
            return new Collection;
        }

        $today = CarbonImmutable::today('Asia/Jakarta')->toDateString();
        $audience = [AnnouncementAudience::EVERYONE->value];
        if ($role = AnnouncementAudience::fromViewer($viewer)) {
            $audience[] = $role->value;
        }

        return Announcement::query()
            ->where('is_published', true)
            ->whereIn('audience', $audience)
            ->where(fn ($query) => $query->whereNull('starts_on')->orWhereDate('starts_on', '<=', $today))
            ->where(fn ($query) => $query->whereNull('ends_on')->orWhereDate('ends_on', '>=', $today))
            ->latest('id')->get(['id', 'title', 'body']);
    }

    /** @param array<string, mixed> $fields */
    public function save(array $fields, ?int $id = null): void
    {
        DB::transaction(function () use ($fields, $id): void {
            $announcement = $id === null ? new Announcement : Announcement::query()->lockForUpdate()->findOrFail($id);
            $announcement->fill($fields + ['starts_on' => null, 'ends_on' => null])->save();

            AuditLog::record($id === null ? 'ANNOUNCEMENT_CREATED' : 'ANNOUNCEMENT_UPDATED', 'Announcement', $announcement->id, [
                'audience' => $announcement->audience->value,
                'is_published' => $announcement->is_published,
                'starts_on' => $announcement->starts_on?->toDateString(),
                'ends_on' => $announcement->ends_on?->toDateString(),
            ]);
        });
    }
}
