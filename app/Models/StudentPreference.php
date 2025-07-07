<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentPreference extends Model
{
    protected $table = 'table_student_preference';
    protected $primaryKey = 'student_preference_id';

    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'student_preference_id',
        'recommendation_id',
        'session_id',
        'student_id',
        'location_preference',
        'coordinate',
        'enabled_dorm',
        'enable_scholarship',
        'other_major',
        'priority_1',
        'priority_2',
        'priority_3',
        'priority_4',
    ];

    public function recommendation() {
        return $this->belongsTo(\App\Models\ResultRecommendation::class, 'recommendation_id', 'recommendation_id');
    }
    public function student() {
        return $this->belongsTo(\App\Models\Student::class, 'student_id', 'student_id');
    }
}
