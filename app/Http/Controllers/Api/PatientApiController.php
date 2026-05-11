<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class PatientApiController extends Controller
{
    public function index()
    {
        $patients = DB::table('patients')
            ->select(
                'id',
                'first_name',
                'last_name',
                'gender',
                'mobile',
                'created_at'
            )
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $patients
        ]);
    }
}