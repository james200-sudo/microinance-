<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_number',
        'account_id',
        'transaction_type',
        'amount',
        'payment_method',
        'balance_before',
        'balance_after',
        'recipient_account_id',
        'mobile_transaction_id',
        'description',
        'performed_by',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function recipientAccount()
    {
        return $this->belongsTo(Account::class, 'recipient_account_id');
    }

    public function accountDestinataire()
    {
        return $this->belongsTo(Account::class, 'recipient_account_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function performer()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function creditPayment()
    {
        return $this->hasOne(CreditPayment::class);
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('transaction_type', $type);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Methods
    public static function generateTransactionNumber()
    {
        return 'TRX-' . now()->format('Ymd') . '-' . str_pad(self::count() + 1, 5, '0', STR_PAD_LEFT);
    }
}
