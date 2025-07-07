<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultSchedule extends Model
{
    protected $table = 'table_consult_schedule';
    protected $primaryKey = 'schedule_id';

    public $incrementing = true;
    protected $ketType = 'string';
    
    protected $fillable = [
        'schedule_id',
        'availability_id',
        'student_id',
        'schedule_status',
        'is_active',
        'created_at',
        'updated_at'
    ];

    public function availability() {
        return $this->belongsTo(\App\Models\Availabilities::class, 'availability_id', 'availability_id');
    }

    public function student() {
        return $this->belongsTo(\App\Models\Student::class, 'student_id', 'student_id');       
    }
}
