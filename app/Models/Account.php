<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'numero_compte',
        'account_type',
        'balance',
        'interest_rate',
        'overdraft_limit',
        'is_active',
        'opened_at',
    ];

    protected static function booted()
    {
        static::creating(function ($account) {
            if (empty($account->numero_compte)) {
                $account->numero_compte = static::generateAccountNumber();
            }
        });
    }

    protected $casts = [
        'balance' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'overdraft_limit' => 'decimal:2',
        'is_active' => 'boolean',
        'opened_at' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function credits()
    {
        return $this->hasMany(Credit::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('account_type', $type);
    }

    // Methods
    public function deposit($amount, $description = null)
    {
        $this->increment('balance', $amount);
        return $this;
    }

    public function withdraw($amount, $description = null)
    {
        if ($this->balance < $amount) {
            throw new \Exception('Solde insuffisant');
        }
        $this->decrement('balance', $amount);
        return $this;
    }

    public function canWithdraw($amount)
    {
        if ($this->account_type === 'courant' && $this->overdraft_limit) {
            return ($this->balance + $this->overdraft_limit) >= $amount;
        }
        return $this->balance >= $amount;
    }

    public static function generateAccountNumber()
    {
        $year = date('Y');
        $sequence = str_pad(static::count() + 1, 6, '0', STR_PAD_LEFT);
        return 'ACC-' . $year . '-' . $sequence;
    }
}
