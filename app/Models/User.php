<?php
// app/Models/User.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'department',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Role methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isManager()
    {
        return $this->role === 'manager';
    }

    public function isDispatcher()
    {
        return $this->role === 'dispatcher';
    }

    public function isDriver()
    {
        return $this->role === 'driver';
    }

    public function hasRole($role)
    {
        if (is_array($role)) {
            return in_array($this->role, $role);
        }
        return $this->role === $role;
    }

    public function hasAnyRole($roles)
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles);
        }
        return $this->role === $roles;
    }

    // Permission methods
    public function can($abilities, $arguments = [])
    {
        if (is_array($abilities)) {
            foreach ($abilities as $ability) {
                if ($this->checkPermission($ability)) {
                    return true;
                }
            }
            return false;
        }
        return $this->checkPermission($abilities);
    }

    protected function checkPermission($permission)
    {
        $permissions = $this->getPermissions();
        return in_array($permission, $permissions);
    }

    public function getPermissions()
    {
        $permissions = [
            'admin' => [
                'manage_users', 'manage_drivers', 'manage_vehicles', 'manage_workshops', 
                'manage_leaves', 'manage_payments', 'view_reports', 'export_data', 'import_data'
            ],
            'manager' => [
                'manage_drivers', 'manage_workshops', 'manage_leaves', 'view_payments', 
                'view_reports', 'export_data'
            ],
            'dispatcher' => [
                'manage_workshops', 'view_drivers', 'view_vehicles', 'view_leaves'
            ],
            'driver' => [
                'view_profile', 'request_leave', 'view_payments', 'view_schedule'
            ],
        ];

        return $permissions[$this->role] ?? [];
    }

    // Scope methods
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeManagers($query)
    {
        return $query->where('role', 'manager');
    }

    public function scopeDrivers($query)
    {
        return $query->where('role', 'driver');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Relationships
    public function driver()
    {
        return $this->hasOne(Driver::class);
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    // Helper methods
    public function getRoleDisplayAttribute()
    {
        return ucfirst($this->role);
    }

    public function getStatusDisplayAttribute()
    {
        return ucfirst($this->status);
    }

    public function isActive()
    {
        return $this->status === 'active';
    }
}
