<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultRecommendation extends Model
{
    protected $table = 'table_result_recommendation';
    protected $primaryKey = 'recommendation_id';
    public $timestamps = false;

    public $incrementing = true;

    protected $fillable = [
        'recommendation_id',
        'session_id',
        'student_id',
        'result_date',
        'province_id',
        'city_id',
        'university_id',
        'university_type',
        'major_id',
        'result_score',
    ];

    public function student() {
        return $this->belongsTo(\App\Models\Student::class, 'student_id', 'student_id');
    }

    public function province() {
        return $this->belongsTo(\App\Models\Student::class, 'province_id', 'province_id');
    }

    public function city() {
        return $this->belongsTo(\App\Models\Student::class, 'city_id', 'city_id');
    }

    public function university() {
        return $this->belongsTo(\App\Models\Student::class, 'university_id', 'university_id');
    }

    public function major() {
        return $this->belongsTo(\App\Models\Student::class, 'major_id', 'major_id');
    }
}
