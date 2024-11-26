<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $table = 'clients';
    protected $fillable = [
        'licence_no',
        'client_registration_no',
        'taxation_id',
        'contractual_agreements_no',
        'location',
        'professional_certifications',
        'healthcare_registration_no',
        'facility_certifications_no',
        'radiation_safety_licenses',
        'week_begin_day',
        'week_begin_time',
        'week_end_day',
        'week_end_time',
        'weekend_begin_day',
        'weekend_begin_time',
        'weekend_end_day',
        'weekend_end_time',
        'overtime_pay',
        'overtime_bill',
        'holiday_pay',
        'holiday_bill',
        'lunch_time',
        'cancellation_hour',
        'cancellation_rate'
    ];

    public function clientusers()
    {
        return $this->hasMany(ClientUser::class);
    }
}
