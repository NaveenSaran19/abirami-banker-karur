<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

$frequency = 'daily';
if (Schema::hasTable('settings')) {
    $frequency = DB::table('settings')->where('key', 'auto_backup_frequency')->value('value') ?? 'daily';
}

$scheduledCommand = Schedule::command('db:backup');

switch ($frequency) {
    case 'every_2_hours_8_to_20':
        $scheduledCommand->between('8:00', '20:00')->everyTwoHours();
        break;
    case 'every_4_hours_8_to_20':
        $scheduledCommand->between('8:00', '20:00')->everyFourHours();
        break;
    case 'hourly_8_to_20':
        $scheduledCommand->between('8:00', '20:00')->hourly();
        break;
    case 'daily':
    default:
        $scheduledCommand->daily();
        break;
}
