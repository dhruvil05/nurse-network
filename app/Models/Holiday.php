<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_id',
        'name_holiday',
        'start_holiday',
        'holiday_startTime',
        'end_holiday',
        'holiday_endTime',
    ];
}
