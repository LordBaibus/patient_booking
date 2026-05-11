<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DoctorApiController extends Controller
{
    public function index()
    {
        $doctors = DB::table('booking_doctors')
            ->select('id', 'code', 'name', 'specialty', 'profile_picture')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $doctors
        ]);
    }
}