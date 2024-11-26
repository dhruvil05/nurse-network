<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\NurseTimer;
use Carbon\Carbon;

class ClockOutTask extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clockout';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $datetime = Carbon::now();;
        $datetime->toDateString();
        $todaysDate = $datetime->format('d-m-Y');
        $data = NurseTimer::where('date', $todaysDate)->where('clock_out', NULL)->get();
        dd($data);
        if($data) {
            $currentTime = $datetime->toTimeString();

            foreach ($data as $item) {
                $item->clock_out = $currentTime ?? "11:55:00";
                $item->update();
            }
        }


    }
}
