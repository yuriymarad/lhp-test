<?php

namespace App\Http\Controllers;

use App\Actions\Attendance\RegisterAttendanceAction;
use App\Data\RegisterAttendanceData;
use App\Http\Requests\RegisterAttendanceRequest;
use App\Models\Event;
use Illuminate\Http\JsonResponse;

class EventAttendanceController extends Controller
{
    public function store(
        Event $event,
        RegisterAttendanceRequest $request,
        RegisterAttendanceAction $action,
    ): JsonResponse {
        $action->handle($event, RegisterAttendanceData::fromRequest($request));

        return response()->json([
            'registered' => true,
            'attendee_count' => $event->attendances()->count(),
        ]);
    }
}
