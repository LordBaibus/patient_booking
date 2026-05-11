<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentDetails;
use App\Models\AppointmentRequest;
use App\Models\Doctor;
use App\Models\User;
use App\Services\AppointmentService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Inertia\Inertia;
use Inertia\Response;

class PatientBookingController extends Controller
{
    public function showDoctorList(Request $request): Response
    {
        $doctors = Doctor::has('schedules')->get();

        return Inertia::render('Patient/Schedule/DoctorList', [
            'doctors' => $doctors,
        ]);
    }

    public function showBooking(Request $request)
    {
        $code = $request->query('code');

        if(is_null($code)) {
            $code = Cookie::get('doctorCode');
        }
        if(is_null($code)) {
            $first = Doctor::first();
            if($first) {
                $code = $first->code;
            }
        }
        $doctor = Doctor::whereCode($code)->first();

        if(is_null($doctor)) {
            return Inertia::render('Patient/Schedule/Booking', [
                'errorMessage' => "Invalid Doctor. Please select another."
            ]);
        }

        Cookie::queue(Cookie::make('doctorCode', $doctor->code, 24 * 60 * 7));

        $slots = AppointmentService::getBookingSlots($doctor);

        return Inertia::render('Patient/Schedule/Booking', [
            'invalid' => false,
            'doctor' => $doctor,
            'slots' => $slots,
            'hiddenDays' => $doctor->getDaysOff(),
            'timeRange' => $doctor->getScheduleTimeRange(),
            'dateRange' => [
                now()->addDay()->toDateString(),
                now()->addDays(15)->toDateString(),
            ],
        ]);
    }

    public function fetchBookingSlots(Request $request) {
        $code = $request->query('code');

        if(is_null($code)) {
            $code = Cookie::get('doctorCode');
        }
        if(is_null($code)) {
            return \response()->json([
                'success' => false,
                'message' => 'Please provide a doctor code.',
            ]);
        }
        $doctor = Doctor::whereCode($code)->first();
        $user = Auth::user();

        if(is_null($doctor)) {
            return \response()->json([
                'success' => false,
                'message' => 'Invalid doctor code given.',
            ]);
        }

        $slots = AppointmentService::getBookingSlots($doctor);

        return \response()->json([
            'success' => true,
            'slots' => $slots,
        ]);
    }

    public function bookAppointment(Request $request) {
        $data = $request->validate([
            'date' => ['required'],
            'code' => ['required', 'exists:booking_doctors,code'],
        ]);

        $doctor = Doctor::whereCode($data['code'])->first();
        if(is_null($doctor)) {
            return \response()->json([
                'success' => false,
                'message' => 'Doctor not found',
            ]);
        }

        // 1. Force the parsing of the exact string sent by the frontend to Manila Time
        $date = \Illuminate\Support\Carbon::parse($data['date'])->setTimezone(config('app.timezone', 'Asia/Manila'));

        // 2. SAFETY CATCH: If the frontend sends the exact current time (UI fallback bug), reject it.
        if (abs($date->diffInSeconds(now())) < 60) {
            return \response()->json([
                'success' => false,
                'message' => 'UI Error: The system received the current time instead of the selected slot. Please refresh the page.',
            ]);
        }

        if(!Auth::user()->canStillBookToday()) {
            return \response()->json([
               'success'=> false,
               'message' => 'You can only book up to 3 appointments per day.'
            ]);
        }

        if(
            AppointmentService::isDoctorBookedAt($doctor, $date) ||
            AppointmentService::isPatientBookedAt(Auth::user()->patient, $date) ||
            AppointmentRequest::isUserBookedAt(Auth::user(), $date)
        ) {
            return \response()->json([
                'success' => false,
                'message' => 'Doctor/Patient already booked this date.',
            ]);
        }

        $schedule = $doctor->schedules()->where('day',$date->dayOfWeek)->first();
        if(is_null($schedule)) {
            return \response()->json([
                'success' => false,
                'message' => 'Schedule not found for ' . $date->format('l, F j, Y g:i A'),
            ]);
        }

        // 3. Save the appointment with the perfectly synced local time!
        $appointment = AppointmentRequest::create([
            'clinic' => $schedule->clinic,
            'user_id' => \Auth::id(),
            'start' => $date->toTimeString(),
            'date' => $date->toDateString(),
            'end' => $date->copy()->addHour()->toTimeString(),
            'doctor_id' =>$doctor->id,
        ]);

        return \response()->json([
            'success' => true,
            'appointment' => $appointment->id,
        ]);
    }
}
