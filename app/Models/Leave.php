<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Leave extends Model
{
    /** @use HasFactory<\Database\Factories\LeaveFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'leave_type',
        'begin_date',
        'end_date',
        'number_leave',
        'is_approved',
        'approved_by',
    ];

    protected $casts = [
        'begin_date' => 'date',
        'end_date' => 'date',
        'is_approved' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class , 'approved_by');
    }
}
