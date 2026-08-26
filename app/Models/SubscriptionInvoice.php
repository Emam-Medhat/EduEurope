<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'subscription_id', 'user_id', 'stripe_invoice_id',
        'amount', 'currency', 'status', 'invoice_url',
        'invoice_pdf', 'paid_at', 'due_date',
    ];

    protected $casts = [
        'paid_at'  => 'datetime',
        'due_date' => 'datetime',
        'amount'   => 'decimal:2',
    ];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function formattedAmount(): string
    {
        return '$' . number_format($this->amount, 2);
    }
}
