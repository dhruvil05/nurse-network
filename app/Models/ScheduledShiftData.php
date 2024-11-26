<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduledShiftData extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'nurse_id',
        'asignee_user_id',
        'position_id',
        'shift_id',
        'shift_date',
        'status',
        'is_deleted',
        'added_date',
        'modified_date',
    ];

    protected $table = "scheduled_shift_data";
}
