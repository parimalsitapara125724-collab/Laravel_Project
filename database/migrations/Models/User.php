<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, LogsActivity;

    public const DONOR_ROLE = 'donor';

    public const ROLES = [
        'admin' => 'Administrator',
        'staff' => 'Staff',
    ];

    // Least privilege: a user created without a role is staff, never an administrator.
    protected $attributes = [
        'role' => 'staff',
        'is_active' => true,
    ];

    // is_admin, role and is_active are deliberately NOT mass-assignable (prevents privilege escalation).
    // is_admin means "may use this portal"; role decides what the person may do inside it.
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Property form works on Laravel 10 and newer ('hashed' needs Laravel 10.14+, installed automatically).
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // passwords are hashed automatically (bcrypt)
        'is_admin' => 'boolean',
        'is_active' => 'boolean',
    ];

    /** The donor profile this login belongs to (only for role "donor"). */
    public function donor(): HasOne
    {
        return $this->hasOne(Donor::class);
    }

    /** Route name of this user's own dashboard. */
    public function homeRoute(): string
    {
        return $this->isDonorAccount() ? 'donor.dashboard' : 'dashboard';
    }

    public function isDonorAccount(): bool
    {
        return ! $this->is_admin && $this->role === self::DONOR_ROLE;
    }

    public function isAdministrator(): bool
    {
        return $this->is_admin && $this->role === 'admin' && $this->is_active;
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? ($this->role === self::DONOR_ROLE ? 'Donor' : ucfirst((string) $this->role));
    }

    // Used by the activity log.
    public function activityLabel(): string
    {
        return $this->name . ' (' . $this->email . ')';
    }
}
