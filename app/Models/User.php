<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles; //

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',      
        'photo',      
        'is_active',  
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    /**
     * Redirect dashboard sesuai role
     */
    public function dashboardRoute(): string
    {
        return match (true) {
            $this->hasRole('superadmin'),
            $this->hasRole('admin')     => 'admin.dashboard',
            $this->hasRole('dokter')    => 'dokter.dashboard',
            $this->hasRole('perawat')   => 'perawat.dashboard',
            $this->hasRole('apoteker')  => 'apoteker.dashboard',
            $this->hasRole('kasir')     => 'kasir.dashboard',
            $this->hasRole('pasien')    => 'pasien.dashboard',
            default                     => 'home',
        };
    }

    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }
}