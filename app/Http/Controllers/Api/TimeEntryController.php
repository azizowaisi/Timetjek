<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Exceptions\TimeEntryException;
use App\Http\Controllers\Api\Concerns\RespondsWithJson;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ClockInRequest;
use App\Http\Requests\Api\ClockOutRequest;
use App\Http\Requests\Api\StoreTimeEntryRequest;
use App\Http\Requests\Api\UpdateTimeEntryRequest;
use App\Models\TimeEntry;
use App\Services\TimeEntryService;
use Illuminate\Http\JsonResponse;

class TimeEntryController extends Controller
{
    use RespondsWithJson;

    public function __construct(
        private readonly TimeEntryService $timeEntryService
    ) {
    }

    /**
     * List time entries for the authenticated user.
     */
    public function index(): JsonResponse
    {
        $entries = $this->timeEntryService->listForUser(request()->user());

        return response()->json($entries);
    }

    /**
     * Clock in: create a new open entry.
     */
    public function clockIn(ClockInRequest $request): JsonResponse
    {
        try {
            $entry = $this->timeEntryService->clockIn($request->user(), $request->validated());
        } catch (TimeEntryException $e) {
            return $this->error($e->getMessage(), $e->getCode(), $e->getErrors());
        }

        return response()->json($entry, 201);
    }

    /**
     * Clock out: close the given open entry.
     */
    public function clockOut(ClockOutRequest $request, TimeEntry $timeEntry): JsonResponse
    {
        try {
            $entry = $this->timeEntryService->clockOut($timeEntry, $request->validated());
        } catch (TimeEntryException $e) {
            return $this->error($e->getMessage(), $e->getCode(), $e->getErrors());
        }

        return response()->json($entry);
    }

    /**
     * Create a manual time entry (for corrections).
     */
    public function store(StoreTimeEntryRequest $request): JsonResponse
    {
        try {
            $entry = $this->timeEntryService->create($request->user(), $request->validated());
        } catch (TimeEntryException $e) {
            return $this->error($e->getMessage(), $e->getCode(), $e->getErrors());
        }

        return response()->json($entry, 201);
    }

    /**
     * Update an existing time entry.
     */
    public function update(UpdateTimeEntryRequest $request, TimeEntry $timeEntry): JsonResponse
    {
        try {
            $entry = $this->timeEntryService->update($timeEntry, $request->validated());
        } catch (TimeEntryException $e) {
            return $this->error($e->getMessage(), $e->getCode(), $e->getErrors());
        }

        return response()->json($entry);
    }

    /**
     * Delete a time entry.
     */
    public function destroy(TimeEntry $timeEntry): JsonResponse
    {
        $this->authorize('delete', $timeEntry);
        $timeEntry->delete();

        return response()->json(null, 204);
    }
}
