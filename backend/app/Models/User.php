<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasRoles;
    
    protected $fillable = [
        'name', 'email', 'password',
    ];
    
    protected $hidden = [
        'password', 'remember_token',
    ];
    
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    
    public function assignedLeads()
    {
        return $this->hasMany(Lead::class, 'assigned_to');
    }
    
    public function campaigns()
    {
        return $this->belongsToMany(Campaign::class);
    }
    
    public function apiKeys()
    {
        return $this->hasMany(ApiKey::class);
    }
}
