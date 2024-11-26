<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Nurse extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_id',
        'position_id',
        'location',
        'insurance_policy_number',
        'agreement',
        'certificates_from_nursing_schools',
        'professional_certification_document	',
        'nursing_license_certification',
        'driving_licence',
        'passport',
        'immunization_records',
        'work_contract_aggrement',
    ];

    protected $table = 'nurses';

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function nurse_timer() {
        return $this->hasMany(NurseTimer::class);
    }
}
