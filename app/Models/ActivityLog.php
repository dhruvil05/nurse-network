<?php

namespace App\Models;

use App\Http\Model\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_name',
        'message',
        'description',
    ];

    protected $table = 'activity_logs';

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->user_id = Auth::id();
        });
    }

    public function activityLogs($user_id = null, $message, $description = null, $msgcode = false) {

        $user_name = '';
        if(!empty($user_id)){

            $user = \DB::select("select * from users where  id = $user_id ");
            $user_name = $user[0]->name;
        }

        if($msgcode === true){
            $message = str_replace('user ', '', $message);
            $message = "$user_name $message";
        }
        return self::create([ 'user_id' => $user_id ?? null,'user_name'=>$user_name ?? null, 'message' => $message, 'description' => json_encode($description) ]);
    }
}
