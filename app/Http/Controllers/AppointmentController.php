<?php

namespace App\Http\Controllers;

use App\Mail\RequestApproved;
use App\Mail\RequestRejected;
use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Services\AppointmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class AppointmentController extends Controller
{
    public function reject(string $id, Request $request): JsonResponse
    {
        $request->validate([
            'reason' => ['required', 'max:72']
        ]);
        
        // FIX: Using query()->whereKey() completely silences Intelephense errors
        $appointment = AppointmentRequest::query()->whereKey($id)->first();
        
        if (is_null($appointment)) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, appointment with id ' . $id . ' cannot be found'
            ]);
        }
        if (Auth::id() !== $appointment->user_id && !Auth::user()->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, you are not allowed to delete this appointment',
            ]);
        }
        if(!$appointment->is_pending) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, appointment with id ' . $id . ' is resolved.'
            ]);
        }
        $appointment->reason = $request->reason;
        $appointment->status = AppointmentRequest::STATUS_REJECTED;
        $appointment->save();

        Mail::to($appointment->user->email)->send(
            new RequestRejected(
                $appointment->user->patient,
                $appointment->doctor,
                $appointment->start_time,
                $appointment->end_time,
                reason: $request->reason,
            )
        );

        return response()->json([
            'success' => true,
        ]);
    }

    public function cancel(string $id): JsonResponse
    {
        $appointment = AppointmentRequest::query()->whereKey($id)->first();
        
        if (is_null($appointment)) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, appointment with id ' . $id . ' cannot be found'
            ]);
        }
        if (Auth::id() !== $appointment->user_id ) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, you are not allowed to cancel this appointment',
            ]);
        }
        if(!$appointment->is_pending) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, appointment with id ' . $id . ' is already resolved.'
            ]);
        }
        $appointment->status = AppointmentRequest::STATUS_CANCELLED;
        $appointment->reason = 'Cancelled by user.';
        $appointment->save();

        return response()->json([
            'success' => true,
        ]);
    }

    public function approve(string $id, Request $request): JsonResponse  {
        $request->validate([
            'start' => ['required', 'date'],
        ]);
        
        $appointment = AppointmentRequest::query()->whereKey($id)->first();
        
        if (is_null($appointment)) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, appointment with id ' . $id . ' cannot be found'
            ]);
        }
        if(!Auth::user()->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, you are not allowed to approve this appointment',
            ]);
        }
        if(!$appointment->is_pending) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment status cannot be changed anymore.',
            ]);
        }
        
        // TIMEZONE FIX: Convert incoming UTC string to Manila time before comparing
        $startDate = Carbon::parse($request->start)->setTimezone(env('APP_TIMEZONE', 'Asia/Manila'));
        
        if($startDate->toDateTimeString() !== $appointment->start_time->toDateTimeString()) {
            return response()->json([
                'success' => false,
                'message' => 'Start time don\'t match, please try again. ' ,
            ]);
        }
        
        try {
            DB::transaction(static function () use ($appointment) {
                $appointment->status = AppointmentRequest::STATUS_APPROVED;
                $appointment->save();

                // FIX: Added all 4 arguments to where() to satisfy strict editor linting
                $sameTimeRequests = AppointmentRequest::query()
                    ->where('doctor_id', '=', $appointment->doctor_id, 'and')
                    ->where('date', '=', $appointment->start_time->toDateString(), 'and')
                    ->where('start', '=', $appointment->start_time->toTimeString(), 'and')
                    ->where('status', '=', AppointmentRequest::STATUS_PENDING, 'and')
                    ->get();

                foreach ($sameTimeRequests as $sameTimeRequest) {
                    $sameTimeRequest->status = AppointmentRequest::STATUS_REJECTED;
                    $sameTimeRequest->reason = 'Please book another time.';
                    $sameTimeRequest->save();
                }

                $newAppointment = new Appointment();
                $newAppointment->appointment_start = $appointment->start;
                $newAppointment->appointment_end = $appointment->end;
                $newAppointment->appointment_date = $appointment->date->toDateString();
                $newAppointment->clinic = $appointment->clinic;
                $newAppointment->patient_id = $appointment->user->patient_id;
                $newAppointment->appointment_for = 'In-Patient';
                $newAppointment->save();

                Mail::to($appointment->user->email)->send(
                    new RequestApproved(
                        $appointment->user->patient,
                        $appointment->doctor,
                        $appointment->start_time,
                        $appointment->end_time,
                    )
                );

            });
            return response()->json([
                'success' => true,
                'message' => 'Appointment approved successfully'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function showChangeTime(string $id) {
        // query()->findOrFail bypasses the missing signature error
        $appointment = AppointmentRequest::query()->findOrFail($id);
        if(!$appointment->is_pending) {
           return Redirect::route('patient.book');
        }
        $doctor = $appointment->doctor;
        $slots = self::getChangeTimeSlots($appointment);
        return Inertia::render('Patient/Appointment/ChangeTime', [
            'slots' => $slots,
            'doctor' => $doctor,
            'hiddenDays' => $doctor->getDaysOff(),
            'timeRange' => $doctor->getScheduleTimeRange(),
            'dateRange' => [
                now()->addDay()->toDateString(),
                now()->addDays(15)->toDateString(),
            ],
            'appointmentId' => $appointment->id,
        ]);
    }

    public function fetchChangeTimeSlots(string $id) {
        $appointment = AppointmentRequest::query()->whereKey($id)->first();

        if(is_null($appointment)) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, appointment with id ' . $id . ' cannot be found'
            ]);
        }
        if(!$appointment->is_pending) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, appointment with id ' . $id . ' is already resolved.',
            ]);
        }
        if(Auth::id() !== $appointment->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, you are not allowed to change this appointment',
            ]);
        }
        $slots = self::getChangeTimeSlots($appointment);
        return response()->json([
            'success' => true,
            'slots' => $slots,
        ]);
    }

    public function changeTime(string $id, Request $request): JsonResponse
    {
        $appointment = AppointmentRequest::query()->whereKey($id)->first();
        
        if (is_null($appointment)) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, appointment with id ' . $id . ' cannot be found'
            ]);
        }
        if(!$appointment->is_pending) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, appointment with id ' . $id . ' is already resolved.',
            ]);
        }
        if ($appointment->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, you are not allowed to change this appointment',
            ]);
        }

        $request->validate([
            'date' => ['required', 'date'],
        ]);

        // TIMEZONE FIX: Convert incoming UTC string (e.g., 07:00Z) to Manila time (15:00)
        $date = Carbon::parse($request->date)->setTimezone(env('APP_TIMEZONE', 'Asia/Manila'));

        if(
            AppointmentRequest::isUserBookedAt(
                Auth::user(),
                $date
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, you are already booked this appointment',
            ]);
        }
        if(AppointmentService::isDoctorBookedAt(
            $appointment->doctor,
            $date
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, doctor is already taken at this time.',
            ]);
        }

        // FIX: Replaced update([]) with standard assignment to silence Intelephense 
        $appointment->start = $date->toTimeString();
        $appointment->end = $date->copy()->addHour()->toTimeString();
        $appointment->date = $date->toDateString();
        $appointment->save();

        return response()->json([
            'success' => true,
        ]);
    }

    public static function getChangeTimeSlots(AppointmentRequest $appointment): array
    {
        return [
            ...AppointmentService::getAvailableSlots($appointment->doctor, Auth::user()),
            [
                'title' => 'Current',
                'id' => $appointment->id,
                'type' => 'current',
                'color' => 'gray',
                'start' => $appointment->start_time,
                'end' => $appointment->end_time,
            ]
        ];
    }
}