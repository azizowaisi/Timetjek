<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\TimeEntry;
use Carbon\Carbon;

class TimeEntryOverlapValidator
{
    /**
     * Check if the given time range overlaps with any existing entries for the user.
     * Exclude the given entry ID when updating.
     */
    public function hasOverlap(
        int $userId,
        Carbon $clockIn,
        ?Carbon $clockOut,
        ?int $excludeEntryId = null
    ): bool {
        $end = $clockOut ?? Carbon::create(9999, 12, 31, 23, 59, 59);
        $query = TimeEntry::where('user_id', $userId)
            ->where('clock_in', '<', $end)
            ->where(function ($q) use ($clockIn) {
                // Existing ends after our start: either has clock_out > clock_in or is open (null)
                $q->where('clock_out', '>', $clockIn)
                    ->orWhereNull('clock_out');
            });

        if ($excludeEntryId !== null) {
            $query->where('id', '!=', $excludeEntryId);
        }

        return $query->exists();
    }
}
