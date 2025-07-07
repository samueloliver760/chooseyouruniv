<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultNote extends Model
{
    protected $table = 'table_consult_note';
    protected $primaryKey = 'note_id';

    public $incrementing = true;
    protected $keyType = 'string';

    protected $fillable = [
        'note_id',
        'schedule_id',
        'student_id',
        'note_topic',
        'note_description',
        'note_summary',
        'created_at',
        'updated_ at',
    ];

    public function schedule() {
        return $this->belongsTo(\App\Models\ConsultSchedule::class, 'schedule_id', 'schedule_id');
    }

    public function student() {
        return $this->belongsTo(\App\Models\Student::class, 'student_id', 'student_id');
    }
}
