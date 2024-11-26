<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class Helper
{
    public static function ActivityLog($user_id=null, $message, $description='')
    {
        $log = new ActivityLog();
        $log->user_id = $user_id ?? Auth::user()->id;
        $log->message = $message;
        $log->description = $description;

        return $log->save();
    }
}