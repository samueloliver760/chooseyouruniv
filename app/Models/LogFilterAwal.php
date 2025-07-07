<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogFilterAwal extends Model
{
    protected $table = 'table_log_filterawal';
    protected $primaryKey = 'filterawal_id';

    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'filterawal_id',
        'session_id',
        'student_id',
        'university_id',
    ];

    public function university() {
        return $this->belongsTo(\App\Models\University::class, 'university_id', 'university_id');
    }

     public function student() {
        return $this->belongsTo(\App\Models\Student::class, 'student_id', 'student_id');
    }   
}
