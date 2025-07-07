<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $table = 'table_teacher';
    protected $primaryKey = 'teacher_id';

    protected $fillable = [
        'teacher_id',
        'user_id',
        'role_id',
        'teacher_name',
        'teacher_gender',
        'teacher_status',
        'teacher_status',
        'teacher_birthdate',
        'teacher_domicile',
        'teacher_is_active',
        'created_at',
        'updated_at',
    ];

    public function user() {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'user_id');
    }

    public function role() {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }
}
