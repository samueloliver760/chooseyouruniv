<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recap extends Model
{
    protected $table = 'table_recap';
    protected $primaryKey = 'recap_id';

    protected $fillable = [
        'recap_id',
        'schedule_id',
        'recap_topic',
        'recap_desc',
        'recap_summary',
        'is_scheduled',
        'created_at',
        'updated_at',
    ];
    
    public function schedule() {
        return $this->belongsTo(\App\Models\ConsultSchedule::class, 'schedule_id', 'schedule_id');
    }
}
