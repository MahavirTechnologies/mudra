<?php

namespace Mahavirtech\Mudra\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mahavirtech\Mudra\Models\Concerns\HasMudraFactory;

class StudentFeeAssignment extends Model
{
    use HasMudraFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'student_id',
        'class_fee_structure_id',
        'discounts',
        'payment_details',
        'penalties',
        'final_amount',
        'status',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'student_id' => 'integer',
        'class_fee_structure_id' => 'integer',
        'discounts' => 'array',
        'payment_details' => 'array',
        'penalties' => 'array',
        'final_amount' => 'decimal:2',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function classFeeStructure(): BelongsTo
    {
        return $this->belongsTo(ClassFeeStructure::class);
    }
}
