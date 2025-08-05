<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ScheduleController extends Controller {
    /**
     * Display a listing of the schedules for a specific date.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function ScheduleList(Request $request): JsonResponse {
        try {
            $validator = Validator::make($request->all(), [
                'date' => 'required|date',
            ]);

            if ($validator->fails()) {
                return Helper::jsonResponse(false, 'Invalid date format', 400, $validator->errors());
            }

            $date   = $request->input('date');
            $userId = auth()->id();

            $schedules = Schedule::where(function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->orWhere('recipient_id', $userId);
            })
                ->whereDate('schedule_date', $date)
                ->with(['property', 'user', 'recipient'])
                ->get()
                ->map(function ($schedule) {
                    $person_name = $schedule->user_id == auth()->id() ? $schedule->recipient->name : $schedule->user->name;
                    return [
                        'schedule_id' => $schedule->id,
                        'date'        => $schedule->schedule_date,
                        'time'        => $schedule->schedule_time,
                        'person_name' => $person_name,
                    ];
                });

            if ($schedules->isEmpty()) {
                return Helper::jsonResponse(true, 'No schedules found for the specified date', 200, []);
            }

            return Helper::jsonResponse(true, 'Schedule list fetched successfully', 200, $schedules);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified schedule.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function ShowSpecificSchedule($id): JsonResponse {
        try {
            $schedule = Schedule::with(['property', 'user', 'recipient'])->findOrFail($id);

            $person_name     = $schedule->user_id == auth()->id() ? $schedule->recipient->name : $schedule->user->name;
            $person_image    = $schedule->user_id == auth()->id() ? $schedule->recipient->avatar : $schedule->user->avatar;
            $person_location = $schedule->user_id == auth()->id() ? $schedule->recipient->address : $schedule->user->avaddressatar;

            $propertyData = [
                'id'                 => $schedule->property->id,
                'property_type_name' => $schedule->property->propertyType->name,
                'property_name'      => $schedule->property->property_name,
                'property_location'  => $schedule->property->property_location,
                'bedroom'            => $schedule->property->bedroom,
                'bathroom'           => $schedule->property->bathroom,
                'property_size'      => (string) $schedule->property->property_size,
                'total_images'       => (string) $schedule->property->photoGalleries->count(),
                'property_image'     => $schedule->property->photoGalleries->first()->image ?? null,
            ];

            $agency = $schedule->property->user->agentInformation->agency;
            if ($agency) {
                $propertyData['agency'] = [
                    'id'    => $agency->id,
                    'name'  => $agency->name,
                    'image' => $agency->avatar,
                ];
            }

            return Helper::jsonResponse(true, 'Schedule fetched successfully', 200, [
                'schedule_id'     => $schedule->id,
                'date'            => $schedule->schedule_date,
                'time'            => $schedule->schedule_time,
                'person_name'     => $person_name,
                'person_image'    => $person_image,
                'person_location' => $person_location,
                'property'        => $propertyData,
            ]);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created schedule in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function CreateSchedule(Request $request): JsonResponse {
        try {
            $validator = Validator::make($request->all(), [
                'property_id'   => 'required|exists:properties,id',
                'recipient_id'  => 'required|exists:users,id',
                'schedule_date' => 'required|date',
                'schedule_time' => 'required',
                'short_details' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return Helper::jsonResponse(false, 'Validation failed', 422, $validator->errors());
            }

            //* Check if a schedule with the same date and time already exists for the same user
            $existingSchedules = Schedule::where('user_id', auth()->id())
                ->where('schedule_date', $request->input('schedule_date'))
                ->where('schedule_time', $request->input('schedule_time'))
                ->exists();

            if ($existingSchedules) {
                return Helper::jsonResponse(false, 'You already have a schedule on this date and time', 422);
            }

            $schedule = Schedule::create([
                'user_id'       => auth()->id(),
                'recipient_id'  => $request->recipient_id,
                'property_id'   => $request->property_id,
                'schedule_date' => $request->schedule_date,
                'schedule_time' => $request->schedule_time,
                'short_details' => $request->short_details,
            ]);

            return Helper::jsonResponse(true, 'Schedule created successfully', 200, $schedule);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred while creating schedule.', 500, ['error' => $e->getMessage()]);
        }
    }
}
