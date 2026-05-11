<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Carbon;

class Doctor extends Model
{
    protected $table = 'booking_doctors';
    /** @use HasFactory<\Database\Factories\DoctorFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'specialty',
        'code',
        'profile_picture',
    ];



    public function schedules()
    {
        return $this->hasMany(DoctorSchedule::class);
    }

    public function appointments() : HasManyThrough {
        return $this->hasManyThrough(
            Appointment::class,          // Final model you want (target)
            AppointmentDetails::class,   // Intermediate model
            'doctor_id',                 // Foreign key on AppointmentDetails pointing to Doctor
            'id',                        // Foreign key on Appointment pointing to AppointmentDetails
            'id',                        // Local key on Doctor
            'appointment_id'            // Local key on AppointmentDetails pointing to Appointment
        );
    }

    public function requests() : HasMany {
        return $this->hasMany(
            AppointmentRequest::class,
            'doctor_id',
        );
    }

    /**
     * @return array{Carbon[], DoctorSchedule|null}  Array of available slots and current schedule
     */
    public function availableSlotsAt(Carbon $date, User $user): array
    {
        $scheduleDay = DoctorSchedule::whereDoctorId($this->id, )
            ->where('day',$date->dayOfWeek)
            ->first();
        if (!$scheduleDay) {
            return [[], null];
        }
        return [$scheduleDay->availableSlotsAt($date, $user), $scheduleDay];
    }

    /**
     * Returns the days (int) where there are no schedule
     * @return array{int}
     */
    public function getDaysOff(): array {
        $schedules = $this->schedules->map(function(DoctorSchedule $schedule) {
            return $schedule->day->value;
        })->values()->toArray();

        return array_values(array_diff([0, 1, 2, 3, 4, 5, 6], $schedules));
    }

    /**
     * Returns the earliest and latest time for the schedule
     * @return array{string,string}
     */
    public function getScheduleTimeRange() : array {
        $minTime = now()->setTime(23,0);
        $maxTime = now()->setTime(0, 0);
        foreach ($this->schedules as $schedule) {
            if($schedule->start_at->hour < $minTime->hour) {
                $minTime = $schedule->start_at->copy();
            }
            if($schedule->end_at->hour > $maxTime->hour) {
                $maxTime = $schedule->end_at->copy();
            }
        }

        return [$minTime->toTimeString(), $maxTime->toTimeString()];
    }

}
