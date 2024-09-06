<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'ifu',
        'email',
        'numero',
        'adresse',
        'password',
        'email_verified_at',
        'is_verified',
        'verification_code',
        'role_id',
        'typeUser'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function commande(){
        return $this->hasMany(Commande::class);
    }

    public function expedition(){
        return $this->hasMany(Expedition::class);
    }

    public function facture()
    {
        return $this->hasMany(Facture::class);
    }


    /**
     *
     * @return bool
     */
    public function isClient()
    {
        return $this->role->name === 'Client';
    }

    public function isAdmin()
    {
        return $this->role === 'Administrateur';
    }

    public function hasPermission($permissionName) {
        if ($this->role) {
            $permissions = $this->role->permissions;
            return $permissions->contains('name', $permissionName);
        }
        return false;
    }
}
