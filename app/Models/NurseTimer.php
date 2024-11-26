<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NurseTimer extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'nurse_id',
        'client_id',
        'position_id',
        'shift_id',
        'date',
        'clock_in',
        'clock_out',
        'comments',
        'ontime_status',
        'break_status'
    ];

    protected $table = 'nurse_timer';

    public function nurse(){
        return $this->belongsTo(Nurse::class);
    }
}
