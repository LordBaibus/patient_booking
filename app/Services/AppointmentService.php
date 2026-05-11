<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AppointmentService
{
    public static function isPatientBookedAt(Patient $patient, Carbon $date) : bool {
        return Appointment::where('patient_id', $patient->id)
            ->where('appointment_date', $date->toDateString())
            ->where('appointment_start', $date->toTimeString())
            ->exists();
    }

    public static function isDoctorBookedAt(Doctor $doctor, Carbon $date) : bool {
        // Check for any approved or pending appointment at that exact date and time
        $hasExistingRequest = AppointmentRequest::whereDate('date', $date)
            ->where('doctor_id', $doctor->id)
            ->whereTime('start', $date)
            ->whereIn('status', [AppointmentRequest::STATUS_APPROVED])
            ->exists();

        // Count only the pending requests
        $pendingCount = AppointmentRequest::whereDate('date', $date)
            ->where('doctor_id', $doctor->id)
            ->whereTime('start', $date)
            ->where('status', AppointmentRequest::STATUS_PENDING)
            ->count();

        // If there's already an approved or pending request OR more than 2 pending ones, return true (doctor is booked)
        return $hasExistingRequest || $pendingCount >= 1;
    }


    /**
     * @param Doctor $doctor
     * @return array
     */
    public static function getBookingSlots(Doctor $doctor): array
    {
        $slots = self::getAvailableSlots($doctor, \Auth::user());

        foreach (Auth::user()->getAppointmentsWith($doctor->id) as $appointment) {
            $slots[] = [
                'id' => $appointment->id,
                'start' => $appointment->start_time,
                'end' => $appointment->end_time,
                'color' => $appointment->getColor(),
                'title' => 'Appointment ',
                'type' => 'booked',
                'clinic' => $appointment->clinic,
                'booked_at' => $appointment->created_at,
                'status' => $appointment->status,
                'reason' => $appointment->reason,
            ];
        }
        return $slots;
    }

    public static function getAvailableSlots(Doctor $doctor, User $user): array
    {
        $today = Carbon::now()->startOfDay();
        $availableSlots = [];

        // Loop through the next 13 days (excluding today)
        for ($i = 1; $i < 15; $i++) {
            $date = $today->copy()->addDays($i); // avoid mutating $today
            [$slots, $schedule] = $doctor->availableSlotsAt($date, $user);
            foreach ($slots as $slot) {
                $availableSlots[] = [
                    'title' => 'Available',
                    'start' => $slot->toDateTimeString(),
                    'end' => $slot->copy()->addHour()->toDateTimeString(),
                    'type' => 'free',
                    'clinic' => $schedule?->clinic ?? 'NULL',
                    'id' =>  $slot->toDateTimeString(),
                ];
            }
        }
        return $availableSlots;
    }



    public static function getBookedSlotsBy(Doctor $doctor): array
    {
        return $doctor->requests()
            ->whereNotIn('status', [AppointmentRequest::STATUS_CANCELLED, AppointmentRequest::STATUS_REJECTED])
            ->get()
            ->map(function (AppointmentRequest $appointment) {
                return [
                    'id' => $appointment->id,
                    'clinic' => $appointment->clinic,
                    'doctor' => $appointment->doctor->name,
                    'start' => $appointment->start_time,
                    'end' => $appointment->end_time,
                    'title' => $appointment->clinic,
                    'patient' => $appointment->user->patient->getFullName(),
                    'status'=> Str::ucfirst($appointment->status),
                    'color' => $appointment->getColor(),
                ];
            })->toArray();
    }

}
