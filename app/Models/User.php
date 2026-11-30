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
