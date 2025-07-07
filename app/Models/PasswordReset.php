<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordReset extends Model
{
    protected $table = 'table_password_resets';
    protected $primaryKey = 'reset_id';

    protected $fillable = [
        'reset_id',
        'user_id',
        'email',
        'token',
        'role_id',
        'created_at'
    ];
    
    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function role() {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    public function getEmailForPasswordReset() {
        return $this->email;
    }
}
