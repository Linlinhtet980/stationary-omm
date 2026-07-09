<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

/**
 * Staff model matching the ERD's `staff` entity.
 *
 * Authenticatable via the "staff" guard (see config/auth.php) and used
 * throughout the Admin module (app/Http/Controllers/Admin/*). RBAC is
 * enforced via the related Role — see EnsureStaffHasRole middleware.
 */
class Staff extends Authenticatable
{
    use Notifiable;

    protected $table = 'staff';

    protected $fillable = [
        'role_id', 'name', 'email', 'phone', 'password', 'address',
        'gender', 'dob', 'image', 'status',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }
}
