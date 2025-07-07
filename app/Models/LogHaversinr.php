<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogHaversinr extends Model
{
    protected $table = 'table_log_haversine';
    protected $primaryKey = 'haversine_id';
    
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'haversine_id',
        'session_id',
        'student_id',
        'university_id',
        'univ_lang',
        'univ_long',
        'lang_radians',
        'long_radians',
        'subr_lang',
        'subr_long',
        'a_value',
        'c_value',
        'd_value',
    ];

        public function university() {
        return $this->belongsTo(\App\Models\University::class, 'university_id', 'university_id');
    }

     public function student() {
        return $this->belongsTo(\App\Models\Student::class, 'student_id', 'student_id');
    }   
}
