<?php

namespace App\Http\Controllers;

use App\Models\AppointmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PatientFeedController extends Controller
{
    public function show() {
        $requests = Auth::user()->requests->sortByDesc('updated_at');
        $appointments = $requests->map(function(AppointmentRequest $request) {
           return [
               'id' => $request->id,
               'doctor' => [
                   'name' => $request->doctor->name,
                   'code' => $request->doctor->code,
               ],
               'start' => $request->start_time,
               'end' => $request->end_time,
               'status' => $request->status,
               'updated_at' => $request->updated_at,
               'reason' => $request->reason,
           ];
        })->values()->toArray();
        return Inertia::render('Patient/Feed', [
            'appointments' => $appointments,
        ]);
    }
}
