<?php
namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

trait SendMail {

    /**
     * @param Request $request
     * @return $this|false|string
     */
    public function sendMail($temp_file, $data, $subject, $toMail) {

        try {
            Mail::send($temp_file, $data, function ($message) use ($toMail, $subject) {
                $message->from(env('MAIL_FROM_ADDRESS'), 'TNN-Total Nurses Network');
                $message->to($toMail);
                /** input your email to send */
                $message->subject($subject);
            });

            return true;

        } catch (\Exception $e) {
            return false;
        }

    }
}