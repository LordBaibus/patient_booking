<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class AppointmentRequest extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    protected $table = 'booking_appointment_requests';

    protected $fillable = [
        'date',
        'start',
        'end',
        'status',
        'user_id',
        'doctor_id',
        'reason',
        'clinic',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    protected $appends = [
        'start_time',
        'end_time',
    ];

    /**
     * Get the full start datetime (date + time) as a Carbon instance.
     */
    public function startTime(): Attribute
    {
        return Attribute::get(
            fn () : Carbon => Carbon::instance($this->date)->setTimeFromTimeString($this->start)
        );
    }

    public function endTime(): Attribute {
        return Attribute::get(
            fn () : Carbon  => Carbon::instance($this->date)->setTimeFromTimeString($this->end)
        );
    }

    public function isApproved(): Attribute  {
        return Attribute::get(
            fn () : bool => $this->status === self::STATUS_APPROVED
        );
    }

    public function isRejected(): Attribute  {
        return Attribute::get(
            fn () : bool => $this->status === self::STATUS_REJECTED,
        );
    }

    public function isPending(): Attribute {
        return Attribute::get(
            fn () : bool => $this->status === self::STATUS_PENDING,
        );
    }

    public function isCancelled(): Attribute  {
        return Attribute::get(
            fn () : bool => $this->status === self::STATUS_CANCELLED,
        );
    }

    public function doctor(): BelongsTo {
        return $this->belongsTo(Doctor::class);
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public static function isUserBookedAt(User $user, Carbon $date) : bool {
        return self::where('user_id', $user->id)
            ->where('date', $date->toDateString())
            ->where('start', $date->toTimeString())
            ->whereIn('status', [self::STATUS_PENDING, self::STATUS_APPROVED, self::STATUS_REJECTED])
            ->exists();
    }

    public function getColor(): string
    {
        return match ($this->status) {
            self::STATUS_REJECTED,
            self::STATUS_CANCELLED => 'red',
            self::STATUS_APPROVED => 'green',
            default => 'gray',
        };
    }


}
