<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // Add this

class AppointmentApiController extends Controller
{
    public function index()
    {
        $appointments = DB::table('booking_appointment_requests')
            ->join('booking_users', 'booking_appointment_requests.user_id', '=', 'booking_users.id')
            ->join('booking_doctors', 'booking_appointment_requests.doctor_id', '=', 'booking_doctors.id')
            ->select(
                'booking_appointment_requests.id',
                'booking_appointment_requests.date',
                'booking_appointment_requests.start', // 15:00:00
                'booking_appointment_requests.end',   // 16:00:00
                'booking_appointment_requests.status',
                'booking_appointment_requests.reason',
                'booking_doctors.name as doctor_name',
                'booking_doctors.specialty',
                'booking_users.email as patient_email'
            )
            ->orderBy('booking_appointment_requests.date', 'desc')
            ->get()
            ->map(function ($appointment) {
                // This ensures the strings are handled correctly before going to the UI
                $appointment->start = Carbon::parse($appointment->start)->format('H:i:s');
                $appointment->end = Carbon::parse($appointment->end)->format('H:i:s');
                return $appointment;
            });

        return response()->json([
            'success' => true,
            'data' => $appointments
        ]);
    }
}