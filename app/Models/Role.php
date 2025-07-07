<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'table_role';
    protected $primaryKey = 'role_id';
    protected $keyType = 'string';
    
    protected $fillable = [
        'role_id',
        'role_name',
        'role_display',
        'role_desc',
        'created_at',
        'updated_at'
    ];

    // public function user() {
    //     return $this->hasMany('App\User');
    // }
}
