<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'profile_photo_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function canDo($action)
    {
        $role = $this->role;

        $permissions = [
            'CRUD' => ['HRD Training Batam', 'HRD Manajer Jakarta', 'HRD Personalia Batam'],
            'CRU' => ['HRD Asisten Manajer Jakarta', 'HRD Payroll Batam'],
            'CR' => ['HRD Supervisor Jakarta'],
        ];

        return match ($action) {
            'delete' => in_array($role, $permissions['CRUD']),
            'update' => in_array($role, array_merge($permissions['CRUD'], $permissions['CRU'])),
            'create' => in_array($role, array_merge($permissions['CRUD'], $permissions['CRU'], $permissions['CR'])),
            'read' => true, // semua boleh baca
            default => false,
        };
    }
}
