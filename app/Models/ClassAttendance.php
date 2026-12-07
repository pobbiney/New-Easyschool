<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassAttendance extends Model
{
    public const STATUSES = ['present', 'absent', 'late', 'excused', 'holiday'];

    /** Statuses that count toward attendance totals and rates. */
    public const COUNTABLE_STATUSES = ['present', 'absent', 'late', 'excused'];

    protected $table = 'class_attendance';

    protected $fillable = [
        'student_id',
        'school_class_id',
        'date',
        'status',
        'academic_year_id',
        'academic_term_id',
        'recorded_by',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function statusLabel(): string
    {
        return ucfirst($this->status);
    }

    public function isCountable(): bool
    {
        return in_array($this->status, self::COUNTABLE_STATUSES, true);
    }

    public static function isCountableStatus(?string $status): bool
    {
        return in_array($status, self::COUNTABLE_STATUSES, true);
    }
}
