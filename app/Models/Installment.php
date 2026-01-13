<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Installment extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'total_amount',
        'installment_count',
        'paid_installments',
        'start_date',
        'description',
    ];

    protected $casts = [
        'start_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function getRemainingAmountAttribute()
    {
        $installmentAmount = $this->total_amount / $this->installment_count;
        $paidAmount = $installmentAmount * $this->paid_installments;
        return $this->total_amount - $paidAmount;
    }
}
