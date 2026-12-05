<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, Auditable;
    use HasRoles {
        hasRole as spatieHasRole;
        hasAnyRole as spatieHasAnyRole;
        hasPermissionTo as spatieHasPermissionTo;
    }

    public function hasPermissionTo($permission, $guardName = null): bool
    {
        if ($this->has_custom_permissions) {
            if ($this->getWildcardClass()) {
                return $this->hasWildcardPermission($permission, $guardName);
            }

            $permissionModel = $this->filterPermission($permission, $guardName);

            return $this->hasDirectPermission($permissionModel);
        }

        return $this->spatieHasPermissionTo($permission, $guardName);
    }

    /**
     * Authorize granular actions (such as edit/delete) while preserving
     * legacy role/permission behavior for users without custom privileges.
     */
    public function canPerformAction(string $granularPermission, ?string $fallbackPermission = null, ?string $fallbackRole = null): bool
    {
        if ($this->has_custom_permissions) {
            return $this->checkPermissionTo($granularPermission);
        }

        if ($this->checkPermissionTo($granularPermission)) {
            return true;
        }

        if ($fallbackPermission && $this->checkPermissionTo($fallbackPermission)) {
            return true;
        }

        if ($fallbackRole && $this->hasRole($fallbackRole)) {
            return true;
        }

        return false;
    }

    public function hasRole($roles, ?string $guard = null): bool
    {
        if ($this->spatieHasRole($roles, $guard)) {
            return true;
        }

        if ($this->department) {
            $deptSlug = str_replace(' ', '_', strtolower($this->department->name));
            $rolesList = is_array($roles) ? $roles : explode('|', (string) $roles);
            if (in_array($deptSlug, $rolesList) || ($deptSlug === 'management' && (in_array('admin', $rolesList) || in_array('front_desk', $rolesList)))) {
                return true;
            }
        }

        return false;
    }

    public function hasAnyRole(...$roles): bool
    {
        if ($this->spatieHasAnyRole(...$roles)) {
            return true;
        }

        if ($this->department) {
            $deptSlug = str_replace(' ', '_', strtolower($this->department->name));
            $flattened = is_array($roles[0] ?? null) ? $roles[0] : $roles;
            $rolesList = [];
            foreach ($flattened as $r) {
                if (is_string($r)) {
                    foreach (explode('|', $r) as $sub) {
                        $rolesList[] = trim($sub);
                    }
                }
            }
            if (in_array($deptSlug, $rolesList) || ($deptSlug === 'management' && (in_array('admin', $rolesList) || in_array('front_desk', $rolesList)))) {
                return true;
            }
        }

        return false;
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'department_id',
        'is_active',
        'has_custom_permissions',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'has_custom_permissions' => 'boolean',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function shifts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Shift::class);
    }

    public function activeShift(): ?Shift
    {
        return $this->shifts()->where('status', 'open')->latest('opened_at')->first();
    }
}
