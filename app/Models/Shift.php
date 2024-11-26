<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'shift_type',
        'shift_position',
        'shift_date',
        'start_time',
        'end_time',
        'break_time',
        'shift_location',
        'status',
    ];

    protected $table = 'shifts';
}
