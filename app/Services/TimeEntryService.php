<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\TimeEntryException;
use App\Models\TimeEntry;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TimeEntryService
{
    public function __construct(
        private readonly TimeEntryOverlapValidator $overlapValidator
    ) {
    }

    /**
     * List time entries for the user, newest first.
     *
     * @return Collection<int, TimeEntry>
     */
    public function listForUser(User $user): Collection
    {
        return $user->timeEntries()->orderByDesc('clock_in')->get();
    }

    /**
     * Clock in: create a new open entry. Fails if user already has an open entry or would overlap.
     *
     * @param  array{gps_lat?: float|null, gps_lng?: float|null}  $data
     * @throws TimeEntryException
     */
    public function clockIn(User $user, array $data = []): TimeEntry
    {
        if ($user->timeEntries()->open()->exists()) {
            throw new TimeEntryException('You already have an active clock-in. Clock out first.');
        }

        $clockIn = Carbon::now();
        if ($this->overlapValidator->hasOverlap($user->id, $clockIn, null)) {
            throw new TimeEntryException(
                'This time would overlap with an existing entry. Choose a different time or edit existing entries first.'
            );
        }

        return $user->timeEntries()->create([
            'clock_in' => $clockIn,
            'clock_out' => null,
            'gps_lat' => $data['gps_lat'] ?? null,
            'gps_lng' => $data['gps_lng'] ?? null,
        ]);
    }

    /**
     * Clock out: close the given open entry. Fails if entry is already closed.
     *
     * @param  array{gps_lat?: float|null, gps_lng?: float|null}  $data
     * @throws TimeEntryException
     */
    public function clockOut(TimeEntry $timeEntry, array $data = []): TimeEntry
    {
        if ($timeEntry->clock_out !== null) {
            throw new TimeEntryException('This entry is already clocked out.');
        }

        $timeEntry->update([
            'clock_out' => now(),
            'gps_lat' => $data['gps_lat'] ?? $timeEntry->gps_lat,
            'gps_lng' => $data['gps_lng'] ?? $timeEntry->gps_lng,
        ]);

        return $timeEntry->fresh();
    }

    /**
     * Create a manual time entry. Fails if the range overlaps existing entries.
     *
     * @param  array{clock_in: string, clock_out?: string|null, gps_lat?: float|null, gps_lng?: float|null, note?: string|null}  $data
     * @throws TimeEntryException
     */
    public function create(User $user, array $data): TimeEntry
    {
        $clockIn = Carbon::parse($data['clock_in']);
        $clockOut = isset($data['clock_out']) ? Carbon::parse($data['clock_out']) : null;

        if ($this->overlapValidator->hasOverlap($user->id, $clockIn, $clockOut)) {
            throw new TimeEntryException(
                'This time range overlaps with an existing entry.',
                422,
                null,
                ['clock_in' => ['The given time range overlaps with another entry.']]
            );
        }

        return $user->timeEntries()->create([
            'clock_in' => $clockIn,
            'clock_out' => $clockOut,
            'gps_lat' => $data['gps_lat'] ?? null,
            'gps_lng' => $data['gps_lng'] ?? null,
            'note' => $data['note'] ?? null,
        ]);
    }

    /**
     * Update an existing time entry. Validates clock_out > clock_in and no overlap.
     *
     * @param  array{clock_in?: string, clock_out?: string|null, gps_lat?: float|null, gps_lng?: float|null, note?: string|null}  $data
     * @throws TimeEntryException
     */
    public function update(TimeEntry $timeEntry, array $data): TimeEntry
    {
        $clockIn = isset($data['clock_in'])
            ? Carbon::parse($data['clock_in'])
            : $timeEntry->clock_in;

        if (array_key_exists('clock_out', $data)) {
            $clockOut = $data['clock_out'] !== null && $data['clock_out'] !== ''
                ? Carbon::parse($data['clock_out'])
                : null;
        } else {
            $clockOut = $timeEntry->clock_out;
        }

        if ($clockOut !== null && $clockOut <= $clockIn) {
            throw new TimeEntryException(
                'Clock out must be after clock in.',
                422,
                null,
                ['clock_out' => ['Clock out must be after clock in.']]
            );
        }

        if ($this->overlapValidator->hasOverlap($timeEntry->user_id, $clockIn, $clockOut, $timeEntry->id)) {
            throw new TimeEntryException(
                'This time range overlaps with an existing entry.',
                422,
                null,
                ['clock_in' => ['The given time range overlaps with another entry.']]
            );
        }

        $timeEntry->update([
            'clock_in' => $clockIn,
            'clock_out' => $clockOut,
            'gps_lat' => $data['gps_lat'] ?? $timeEntry->gps_lat,
            'gps_lng' => $data['gps_lng'] ?? $timeEntry->gps_lng,
            'note' => $data['note'] ?? $timeEntry->note,
        ]);

        return $timeEntry->fresh();
    }
}
