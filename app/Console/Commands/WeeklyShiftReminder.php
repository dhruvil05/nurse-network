<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Mail;

class WeeklyShiftReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clientReminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Client Weekly Shift Reminder';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();
        $weekStartDate = $now->startOfWeek()->format('Y-m-d');
        $weekEndDate = $now->endOfWeek()->format('Y-m-d');
        $users = DB::table('users')
            ->where(['role_id' => 2, 'is_deleted' => 0, 'status' => 'Active'])
            ->get();

        if($users){
            foreach($users as $user){
                $shift_data = DB::table('scheduled_shift_data')
                    ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                    ->join('users', 'nurses.user_id', '=', 'users.id')
                    ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                    ->where('scheduled_shift_data.client_id', '=', $user->id)
                    ->whereBetween('scheduled_shift_data.shift_date', [$weekStartDate, $weekEndDate])
                    ->whereIn('scheduled_shift_data.status', [1,3])
                    ->get();

                if(!$shift_data->isEmpty()){
                    $data = [
                        'user' => $user,
                        'shift_data' => $shift_data,
                    ];
                    
                        Mail::send('mail.client_weekly_shift_reminder', $data, function($message)use($user){
                            $message->to($user->email)
                            ->subject('Shift Reminder');
                        });
                }
            }
        }
    }
}
