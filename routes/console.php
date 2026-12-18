<?php

use App\Console\Commands\UpdateBotStatsCommand;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Scheduled tasks
|--------------------------------------------------------------------------
*/

Schedule::command(UpdateBotStatsCommand::class)
    ->everyFiveMinutes()
    ->sentryMonitor();
