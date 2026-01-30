<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'account_number',
        'first_name',
        'last_name',
        'cni_number',
        'phone',
        'phone_secondary',
        'email',
        'address',
        'city',
        'activity_type',
        'activity_description',
        'photo_path',
        'cni_front_path',
        'cni_back_path',
        'created_by',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function accounts()
    {
        return $this->hasMany(Account::class);
    }

    public function credits()
    {
        return $this->hasMany(Credit::class);
    }

    public function documents()
    {
        return $this->hasMany(ClientDocument::class);
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getTotalBalanceAttribute()
    {
        return $this->accounts->sum('balance');
    }

    public function getTotalCreditsAttribute()
    {
        return $this->credits->where('status', 'active')->sum('balance_remaining');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByActivityType($query, $activityType)
    {
        return $query->where('activity_type', $activityType);
    }

    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }

    // Methods
    public static function generateAccountNumber()
    {
        return 'MF-' . date('Y') . '-' . str_pad(self::count() + 1, 5, '0', STR_PAD_LEFT);
    }
}
