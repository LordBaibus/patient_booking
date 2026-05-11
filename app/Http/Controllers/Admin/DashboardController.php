<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Models\Doctor;
use App\Services\AppointmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request) {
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
            return Inertia::render('Admin/Dashboard', [
                'errorMessage' => 'Doctor not found. Please select another doctor.',
            ]);
        }
        Cookie::queue(Cookie::make('doctorCode', $doctor->code, 24 * 60 * 7));

        $slots = AppointmentService::getBookedSlotsBy($doctor);
        $clinicCounts = self::fetchClinicCounts($doctor);
        return Inertia::render('Admin/Dashboard', [
            'doctor' => $doctor,
            'timeRange' => $doctor->getScheduleTimeRange(),
            'slots' => $slots,
            'clinicCounts' => $clinicCounts,
            'valid' => true,
        ]);
    }

    public function fetchAppointmentSlots(Request $request) {
        $code = $request->query('code');
        if(is_null($code)) {
            $code = Cookie::get('doctorCode');
        }
        if(is_null($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid doctor code'
            ]);
        }
        $doctor = Doctor::whereCode($code)->first();
        if(is_null($doctor)) {
            return response()->json([
                'success' => false,
                'message' => 'Doctor not found',
            ]);
        }

        return response()->json([
            'success' => true,
            'slots' => AppointmentService::getBookedSlotsBy($doctor),
            'clinicCounts' => self::fetchClinicCounts($doctor),
        ]);

    }

    public static function fetchClinicCounts(Doctor $doctor): array
    {
        return AppointmentRequest::selectRaw('clinic, COUNT(*) as count')
            ->groupBy('clinic')
            ->where('doctor_id', $doctor->id)
            ->whereIn('status', [AppointmentRequest::STATUS_APPROVED, AppointmentRequest::STATUS_PENDING])
            ->get()->map(function ($item) {
                return [
                    'clinic' => $item->clinic,
                    'count' => $item->count,
                ];
            })
            ->toArray();
    }


}
