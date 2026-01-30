<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditPayment extends Model
{
    protected $fillable = [
        'credit_id',
        'transaction_id',
        'amount',
        'payment_method',
        'mobile_transaction_id',
        'payment_date',
        'late_days',
        'penalty_amount',
        'notes',
        'performed_by',
        'type', // 'installment' (échéance) or 'payment' (paiement réel)
        'numero_echeance',
        'date_echeance',
        'principal_amount',
        'interest_amount',
        'status', // 'pending', 'paid', 'partially_paid'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'penalty_amount' => 'decimal:2',
        'payment_date' => 'date',
        'date_echeance' => 'date',
        'principal_amount' => 'decimal:2',
        'interest_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations
    public function credit()
    {
        return $this->belongsTo(Credit::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function performer()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    // Scopes
    public function scopeLate($query)
    {
        return $query->where('late_days', '>', 0);
    }

    public function scopeByMonth($query, $month, $year)
    {
        return $query->whereMonth('payment_date', $month)
                     ->whereYear('payment_date', $year);
    }

    // Methods
    public function getTotalPaidAttribute()
    {
        return $this->amount + $this->penalty_amount;
    }
}
