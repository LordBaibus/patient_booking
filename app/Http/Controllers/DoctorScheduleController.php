<?php

namespace App\Http\Controllers;

use App\Models\AppointmentRequest;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class DoctorScheduleController extends Controller
{
    public function create(Request $request, string $id)
    {
        $doctor = Doctor::findOrFail($id);
        if($doctor->schedules()->exists()) {
            return redirect(route('admin.dashboard'));
        }
        $user = Auth::user();
        if(!$user->is_admin) {
            return redirect(route('patient.dashboard'));
        }

        return Inertia::render('Admin/CreateSchedule',  [
            'doctor' => $doctor,
        ]);
    }

    public function store(Request $request, string $id) {
        $doctor = Doctor::findOrFail($id);
        $user = Auth::user();
        if(!$user->is_admin || $doctor->schedules()->exists()) {
            return redirect()->back()->with('message', "You cannot create a schedule for this doctor.",);
        }
        $data = $request->validate([
            'events.*.clinic' => ['required', 'string'],
            'events.*.day' => ['required', 'numeric'],
            'events.*.start' => ['required', 'date'],
            'events.*.end' => ['required', 'date'],
            'events.*.break_start' => ['nullable', 'date'],
            'events.*.break_end' => ['nullable', 'date'],
        ]);

        foreach ($data['events'] as $event) {
            DoctorSchedule::create([
                'doctor_id' => $doctor->id,
                'clinic' => $event['clinic'],
                'day' => $event['day'],
                'start' => Carbon::parse($event['start'])->toTimeString(),
                'end' => Carbon::parse($event['end'])->toTimeString(),
                'break_start' => isset($event['break_start']) ? Carbon::parse($event['break_start'])->toTimeString() : null,
                'break_end' => isset($event['break_end']) ? Carbon::parse($event['break_end'])->toTimeString() : null,
            ]);
        }

        return redirect($user->getDashboardLink().'?code='.$doctor->code);
    }

    public function view(string $id)
    {
        $doctor = Doctor::findOrFail($id);

        if(!$doctor->schedules()->exists()) {
            return redirect()->route('doctor.list');
        }
        $slots = $doctor->schedules->flatMap(function (DoctorSchedule $s) {
            if ($s->break_start && $s->break_end) {
                return [
                    [
                        'id' => $s->id . '-1',
                        'clinic' => $s->clinic,
                        'start' => $s->start_at,
                        'end' => $s->break_start_at,
                        'title' => $s->clinic,
                        'day' => $s->day,
                    ],
                    [
                        'id' => $s->id . '-2',
                        'clinic' => $s->clinic,
                        'start' => $s->break_end_at,
                        'end' => $s->end_at,
                        'title' => $s->clinic,
                        'day' => $s->day,
                    ],
                ];
            }

            // No break, return a single slot
            return [[
                'id' => $s->id,
                'clinic' => $s->clinic,
                'start' => $s->start_at,
                'end' => $s->end_at,
                'title' => $s->clinic,
                'day' => $s->day,
            ]];
        });
        return Inertia::render('Admin/Doctor/ViewSchedule', [
            'doctor' => $doctor,
            'slots' => $slots,
            'range' => $doctor->getScheduleTimeRange(),
        ]);
    }

    public function edit(string $id) {
        $doctor = Doctor::findOrFail($id);

        if(!$doctor->schedules()->exists()) {
            return redirect()->route('doctor.list');
        }

        $schedules = $doctor->schedules->flatMap(function (DoctorSchedule $s) {
            if ($s->break_start && $s->break_end) {
                return [
                    [
                        'id' => $s->id . '-1',
                        'clinic' => $s->clinic,
                        'start' => $s->start_at->toDateTimeString(),
                        'end' => $s->break_start_at->toDateTimeString(),
                        'title' => $s->clinic,
                        'day' => $s->day,
                    ],
                    [
                        'id' => $s->id . '-2',
                        'clinic' => $s->clinic,
                        'start' => $s->break_end_at->toDateTimeString(),
                        'end' => $s->end_at->toDateTimeString(),
                        'title' => $s->clinic,
                        'day' => $s->day,
                    ],
                ];
            }

            // No break, return a single slot
            return [[
                'id' => $s->id,
                'clinic' => $s->clinic,
                'start' => $s->start_at->toDateTimeString(),
                'end' => $s->end_at->toDateTimeString(),
                'title' => $s->clinic,
                'day' => $s->day,
            ]];
        });
        return Inertia::render('Admin/Doctor/EditSchedule', [
            'doctor' => $doctor,
            'schedule' => $schedules,
        ]);
    }

    public function update(string $id, Request $request) {
        $doctor = Doctor::findOrFail($id);
        $user = Auth::user();
        if(!$user?->is_admin || !$doctor->schedules()->exists()) {
            return response()->json([
                'message' => 'You cannot edit the schedule for this doctor.',
                'success' => false,
            ]);
        }

        $data = $request->validate([
            'events.*.clinic' => ['required', 'string'],
            'events.*.start' => ['required', 'date'],
            'events.*.end' => ['required', 'date'],
            'events.*.break_start' => ['nullable', 'date'],
            'events.*.break_end' => ['nullable', 'date'],
        ]);

        try {
            DB::transaction(static function() use ($doctor, $data) {
                $existingSchedules = $doctor->schedules->keyBy(fn($schedule) => $schedule->day->value);
                $incomingDays = [];

                foreach ($data['events'] as $event) {
                    $start = Carbon::parse($event['start']);
                    $end = Carbon::parse($event['end']);
                    $breakStart = isset($event['break_start']) ? Carbon::parse($event['break_start']) : null;
                    $breakEnd = isset($event['break_end']) ? Carbon::parse($event['break_end']) : null;
                    $day = $start->dayOfWeek;

                    $incomingDays[] = $day;

                    $scheduleData = [
                        'clinic' => $event['clinic'],
                        'start' => $start->toTimeString(),
                        'end' => $end->toTimeString(),
                        'break_start' => $breakStart?->toTimeString(),
                        'break_end' => $breakEnd?->toTimeString(),
                    ];

                    if ($existingSchedules->has($day)) {
                        // Update the existing schedule
                        $existingSchedules[$day]->update($scheduleData);

                        $appointmentsToReject = AppointmentRequest::whereDoctorId($doctor->id)
                            ->where('status', AppointmentRequest::STATUS_PENDING)
                            ->where(DB::raw("DAYOFWEEK(date)"), $day+1)
                            ->where(function ($query) use ($start, $end, $breakStart, $breakEnd) {
                                $query->whereTime('start', '<', $start->toTimeString())
                                    ->orWhereTime('start', '>=', $end->toTimeString());
                                if ($breakStart && $breakEnd) {
                                    $query->orWhere(function ($q2) use ($breakStart, $breakEnd) {
                                        $q2->whereTime('start', '>=', $breakStart->toTimeString())
                                            ->whereTime('start', '<', $breakEnd->toTimeString());
                                    });
                                }
                            })
                            ->get();
                        foreach ($appointmentsToReject as $appointment) {
                            $appointment->update([
                                'status' => AppointmentRequest::STATUS_REJECTED,
                                'reason' => 'Doctor schedule updated: outside new time range',
                            ]);
                        }

                    } else {
                        // Create new schedule
                        DoctorSchedule::create([
                            'doctor_id' => $doctor->id,
                            'day' => $day,
                            ...$scheduleData
                        ]);
                    }
                }

                // Delete schedules for days that are no longer present in the new data
                foreach ($existingSchedules as $day => $schedule) {
                    if (!in_array($day, $incomingDays, true)) {
                        $appointmentsToReject = AppointmentRequest::whereDoctorId($doctor->id)
                            ->where('status', AppointmentRequest::STATUS_PENDING)
                            ->where(DB::raw("DAYOFWEEK(date)"), $day+1)
                            ->get();
                        foreach ($appointmentsToReject as $appointment) {
                            $appointment->update([
                                'status' => AppointmentRequest::STATUS_REJECTED,
                                'reason' => 'Doctor schedule updated: outside new time range',
                            ]);
                        }
                        $schedule->delete();
                    }
                }
            });
            return response()->json([
                'success' => true,
            ]);
        } catch(\Throwable $e) {
            return response()->json([
                'message' => $e->getTraceAsString(),
                'success' => false,
            ]);
        }

    }


}
