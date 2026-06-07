<?php

namespace Mahavirtech\Mudra\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mahavirtech\Mudra\Models\Concerns\HasMudraFactory;

class FeePayment extends Model
{
    use HasMudraFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'student_fee_assignment_id',
        'amount_payable',
        'discount',
        'amount_paid',
        'payment_mode',
        'transaction_reference',
        'payment_date',
        'penalty_paid',
        'payment_details',
        'status',
        'user_id',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'student_fee_assignment_id' => 'integer',
        'amount_payable' => 'decimal:2',
        'discount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'payment_date' => 'date',
        'penalty_paid' => 'decimal:2',
        'payment_details' => 'array',
        'user_id' => 'integer',
    ];

    public function studentFeeAssignment(): BelongsTo
    {
        return $this->belongsTo(StudentFeeAssignment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model', User::class));
    }
}
