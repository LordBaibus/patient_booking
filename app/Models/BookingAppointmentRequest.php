<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingAppointmentRequest extends Model
{
    use HasFactory;

    protected $table = 'booking_appointment_requests';

    protected $fillable = [
        'user_id',
        'doctor_id',
        'start',
        'end',
        'date',
        'status',
        'reason',
        'clinic',
    ];

    protected $casts = [
        'date' => 'date',
        'start' => 'datetime:H:i:s',
        'end' => 'datetime:H:i:s',
    ];

    // Relationships
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function user()
    {
        return $this->belongsTo(BookingUser::class, 'user_id');
    }
}