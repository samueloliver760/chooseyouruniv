<?php

namespace App\Models;

use App\Models\Role;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{   
    use CanResetPassword, Notifiable;
    use HasRoles;
    protected $table = 'table_user';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    
    protected $fillable = [
        'user_id',
        'user_name',
        'user_email',
        'user_role_id',
        'user_password',
        'user_is_suspended',
        'user_is_activated',
        'created_at',
        'updated_at',
    ];

    public function role() {
        return $this->belongsTo(\App\Models\Role::class, 'user_role_id', 'role_id');
    }

    public function getAuthPassword() {
        return $this->user_password;
    }

    public function getPasswordAttribute() {
        return $this->attributes['user_password'];
    }

    public function setPasswordAttribute($value) {
        $this->attributes['user_password'] = bcrypt($value);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPassword($token));
    }

    public function username() {
        return 'user_email';
    }
    
    public function getEmailForPasswordReset()
    {
        return $this->user_email;
    }

    public function getEmailAttribute() {
        return $this->attributes['user_email'];
    }

    public function setEmailAttribute($value) {
        $this->attributes['user_email'] = $value;
    }

        /**
     * Check if the user has a specific permission.
     *
     * @param string $permission
     * @return bool
     */

    public function authorize($permission) {
        $rbac_on = config('rbac.on');

        $role = Role::find($this->user_role_id);

        if (!$role) return false;

        $user_role_name = $role->role_id;
        $role_permissions = config('rbac.' . $user_role_name) ?? [];
        $role_permissions[] = 'home';

        if ($rbac_on) {
            if (! in_array($permission, $role_permissions)) {
                return false;
            }
        }
        return true;

    }

}