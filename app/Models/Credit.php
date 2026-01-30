<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Credit extends Model
{
    use HasFactory;

    protected $fillable = [
        'credit_number',
        'client_id',
        'account_id',
        'amount',
        'interest_rate',
        'duration_months',
        'total_to_repay',
        'monthly_payment',
        'amount_paid',
        'balance_remaining',
        'purpose',
        'status',
        'requested_by',
        'approved_by',
        'disbursement_date',
        'first_payment_date',
        'last_payment_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'total_to_repay' => 'decimal:2',
        'monthly_payment' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'balance_remaining' => 'decimal:2',
        'disbursement_date' => 'date',
        'first_payment_date' => 'date',
        'last_payment_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payments()
    {
        return $this->hasMany(CreditPayment::class);
    }

    // Alias français pour payments
    public function remboursements()
    {
        return $this->hasMany(CreditPayment::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // Methods
    public static function generateCreditNumber()
    {
        return 'CRD-' . now()->format('Y') . '-' . str_pad(self::count() + 1, 5, '0', STR_PAD_LEFT);
    }

    public function calculateMonthlyPayment()
    {
        $monthlyRate = $this->interest_rate / 100 / 12;
        $numPayments = $this->duration_months;

        if ($monthlyRate == 0) {
            return $this->amount / $numPayments;
        }

        return ($this->amount * $monthlyRate * pow(1 + $monthlyRate, $numPayments)) /
               (pow(1 + $monthlyRate, $numPayments) - 1);
    }

    public function getRemainingDaysAttribute()
    {
        if (!$this->last_payment_date) {
            return null;
        }
        return now()->diffInDays($this->last_payment_date);
    }

    public function getDefaultStatusAttribute()
    {
        if ($this->status === 'defaulted') {
            return true;
        }

        if ($this->last_payment_date && now()->isAfter($this->last_payment_date)) {
            $daysLate = now()->diffInDays($this->last_payment_date);
            return $daysLate > 30;
        }

        return false;
    }
}
