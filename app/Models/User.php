<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
        'client_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    // Relations
    public function clients()
    {
        return $this->hasMany(Client::class, 'created_by');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'performed_by');
    }

    public function creditsRequested()
    {
        return $this->hasMany(Credit::class, 'requested_by');
    }

    public function creditsApproved()
    {
        return $this->hasMany(Credit::class, 'approved_by');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // Accessors
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isDirecteur()
    {
        return $this->role === 'directeur';
    }

    public function isSuperviseur()
    {
        return $this->role === 'superviseur';
    }

    public function isAgentCredit()
    {
        return $this->role === 'agent_credit';
    }

    public function isCaissier()
    {
        return $this->role === 'caissier';
    }
}
