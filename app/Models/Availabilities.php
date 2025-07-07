<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Availabilities extends Model
{
    protected $table = 'table_avilabilities';
    protected $primaryKey = 'availability_id';

    public $incrementing = true;
    protected $keyType = 'string';

    protected $fillable = [
        'availability_id',
        'teacher_id',
        'available_date',
        'consult_place',
        'start_time',
        'end_time',
        'availability_status',
        'created_at',
        'updated_at'
    ];

    public function teacher() {
        return $this->belongsTo(\App\Models\Teacher::class, 'teacher_id', 'teacher_id');
    }
}
