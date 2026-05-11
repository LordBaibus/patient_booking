<?php

namespace App\Models;

use App\Enums\DayOfWeek;
use App\Services\AppointmentService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class DoctorSchedule extends Model
{
    protected $table = 'doctor_schedules';
    /** @use HasFactory<\Database\Factories\DoctorScheduleFactory> */
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'start',
        'end',
        'day',
        'break_start',
        'break_end',
        'clinic',
    ];

    protected $casts = [
        'day' => DayOfWeek::class,
    ];

    protected $appends = [
        'start_at',
        'end_at'
    ];

    public function doctor(): BelongsTo {
        return $this->belongsTo(Doctor::class, 'doctor_id', 'id');
    }

    public function startAt() : Attribute {
        return Attribute::get(function ($attributes) : Carbon {
            return Carbon::createFromFormat('H:i:s', $this->start)
                ->dayOfWeek($this->day->value);
        });
    }

    public function endAt() : Attribute {
        return Attribute::get(function ($attributes) : Carbon {
            return Carbon::createFromFormat('H:i:s', $this->end)
                ->dayOfWeek($this->day->value);
        });
    }

    public function breakStartAt() : Attribute {
        return Attribute::get(function ($attributes) : Carbon {
            return Carbon::createFromFormat('H:i:s', $this->break_start)
                ->dayOfWeek($this->day->value);
        });
    }

    public function breakEndAt() : Attribute {
        return Attribute::get(function ($attributes) : Carbon {
            return Carbon::createFromFormat('H:i:s', $this->break_end)
                ->dayOfWeek($this->day->value);
        });
    }

    public function availableSlotsAt(Carbon $date, ?User $user = null): array
    {
        if (!$this->start || !$this->end) {
            return [];
        }

        $availableTime = [];
        // Parse times as Carbon objects on the given date
        $start = $this->start_at->setDateFrom($date);
        $breakStart = $this->break_start ? $this->break_start_at->setDateFrom($date) : null;
        $breakEnd = $this->break_end ? $this->break_end_at->setDateFrom($date) : null;
        $end = $this->end_at->setDateFrom($date);

        // 1-hour slots before break
        $current = $start->copy();
        while ($current < ($breakStart ?? $end)) {
            if(
                AppointmentService::isPatientBookedAt($user->patient, $current) ||
                AppointmentService::isDoctorBookedAt($this->doctor, $current) ||
                AppointmentRequest::isUserBookedAt($user, $current)
            ) {
                $current->addHour();
                continue;
            }
            $availableTime[] = $current->copy();
            $current->addHour();
        }

        if(!is_null($breakStart) && !is_null($breakEnd)) {
            $current = $breakEnd->copy();

            while ($current < $end) {

                if(
                    AppointmentService::isPatientBookedAt($user->patient, $current) ||
                    AppointmentService::isDoctorBookedAt($this->doctor, $current) ||
                    AppointmentRequest::isUserBookedAt($user, $current)
                ) {
                    $current->addHour();
                    continue;
                }
                $availableTime[] = $current->copy();
                $current->addHour();
            }
        }

        return $availableTime;
    }


}
