<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmploymentDetail extends Model
{
    /** @use HasFactory<\Database\Factories\EmploymentDetailFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'salary',
        'epf_no',
        'socso_nu',
        'taxid',
        'number_holiday_leave',
        'number_sick_leave',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
