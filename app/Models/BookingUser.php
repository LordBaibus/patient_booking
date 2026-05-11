<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingUser extends Model
{
    protected $table = 'booking_users';

    protected $fillable = [
        'email',
        'password',
        'role',
        'patient_id',
        'admin_id',
    ];
}