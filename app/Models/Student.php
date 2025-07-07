<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'table_student';
    protected $primaryKey = 'student_id';

    protected $fillable = [
        'student_id',
        'user_id',
        'role_id',
        'student_name',
        'student_gender',
        'student_birthdate',
        'student_domicile',
        'student_class',
        'student_graduate_year',
        'student_is_active',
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
