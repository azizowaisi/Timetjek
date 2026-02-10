<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TimeEntry;
use App\Services\TimeEntryOverlapValidator;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TimeEntryController extends Controller
{
    /**
     * List time entries for the authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $entries = $request->user()
            ->timeEntries()
            ->orderByDesc('clock_in')
            ->get();

        return response()->json($entries);
    }

    /**
     * Clock in: create a new open entry.
     */
    public function clockIn(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->timeEntries()->whereNull('clock_out')->exists()) {
            return response()->json([
                'message' => 'You already have an active clock-in. Clock out first.',
            ], 422);
        }

        $clockIn = Carbon::now();
        if (TimeEntryOverlapValidator::hasOverlap($user->id, $clockIn, null)) {
            return response()->json([
                'message' => 'This time would overlap with an existing entry. Choose a different time or edit existing entries first.',
            ], 422);
        }

        $validated = $request->validate([
            'gps_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'gps_lng' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $entry = $user->timeEntries()->create([
            'clock_in' => $clockIn,
            'clock_out' => null,
            'gps_lat' => $validated['gps_lat'] ?? null,
            'gps_lng' => $validated['gps_lng'] ?? null,
        ]);

        return response()->json($entry, 201);
    }

    /**
     * Clock out: close the given open entry.
     */
    public function clockOut(Request $request, TimeEntry $timeEntry): JsonResponse
    {
        if ($timeEntry->user_id !== $request->user()->id) {
            abort(404);
        }
        if ($timeEntry->clock_out !== null) {
            return response()->json([
                'message' => 'This entry is already clocked out.',
            ], 422);
        }

        $validated = $request->validate([
            'gps_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'gps_lng' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $timeEntry->update([
            'clock_out' => now(),
            'gps_lat' => $validated['gps_lat'] ?? $timeEntry->gps_lat,
            'gps_lng' => $validated['gps_lng'] ?? $timeEntry->gps_lng,
        ]);

        return response()->json($timeEntry);
    }

    /**
     * Create a manual time entry (for corrections).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'clock_in' => ['required', 'date'],
            'clock_out' => ['nullable', 'date', 'after:clock_in'],
            'gps_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'gps_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $clockIn = Carbon::parse($validated['clock_in']);
        $clockOut = isset($validated['clock_out']) ? Carbon::parse($validated['clock_out']) : null;

        if (TimeEntryOverlapValidator::hasOverlap($request->user()->id, $clockIn, $clockOut)) {
            return response()->json([
                'message' => 'This time range overlaps with an existing entry.',
                'errors' => ['clock_in' => ['The given time range overlaps with another entry.']],
            ], 422);
        }

        $entry = $request->user()->timeEntries()->create([
            'clock_in' => $clockIn,
            'clock_out' => $clockOut,
            'gps_lat' => $validated['gps_lat'] ?? null,
            'gps_lng' => $validated['gps_lng'] ?? null,
            'note' => $validated['note'] ?? null,
        ]);

        return response()->json($entry, 201);
    }

    /**
     * Update an existing time entry.
     */
    public function update(Request $request, TimeEntry $timeEntry): JsonResponse
    {
        if ($timeEntry->user_id !== $request->user()->id) {
            abort(404);
        }

        $validated = $request->validate([
            'clock_in' => ['sometimes', 'date'],
            'clock_out' => ['nullable', 'date'],
            'gps_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'gps_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $clockIn = isset($validated['clock_in'])
            ? Carbon::parse($validated['clock_in'])
            : $timeEntry->clock_in;
        $clockOut = array_key_exists('clock_out', $validated)
            ? ($validated['clock_out'] ? Carbon::parse($validated['clock_out']) : null)
            : $timeEntry->clock_out;

        if ($clockOut !== null && $clockOut <= $clockIn) {
            return response()->json([
                'message' => 'Clock out must be after clock in.',
                'errors' => ['clock_out' => ['Clock out must be after clock in.']],
            ], 422);
        }

        if (TimeEntryOverlapValidator::hasOverlap($request->user()->id, $clockIn, $clockOut, $timeEntry->id)) {
            return response()->json([
                'message' => 'This time range overlaps with an existing entry.',
                'errors' => ['clock_in' => ['The given time range overlaps with another entry.']],
            ], 422);
        }

        $timeEntry->update([
            'clock_in' => $clockIn,
            'clock_out' => $clockOut,
            'gps_lat' => $validated['gps_lat'] ?? $timeEntry->gps_lat,
            'gps_lng' => $validated['gps_lng'] ?? $timeEntry->gps_lng,
            'note' => $validated['note'] ?? $timeEntry->note,
        ]);

        return response()->json($timeEntry);
    }

    /**
     * Delete a time entry.
     */
    public function destroy(Request $request, TimeEntry $timeEntry): JsonResponse
    {
        if ($timeEntry->user_id !== $request->user()->id) {
            abort(404);
        }
        $timeEntry->delete();
        return response()->json(null, 204);
    }
}
