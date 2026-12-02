<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('rent:mark-overdue')
    ->dailyAt('00:05')
    ->timezone('Africa/Dar_es_Salaam');

// Expire active leases whose end_date has passed + send 7-day warning SMS
Schedule::command('leases:expire --notify-days=7')
    ->dailyAt('00:10')
    ->timezone('Africa/Dar_es_Salaam')
    ->withoutOverlapping();

// Send 3-day expiry reminders (evening run)
Schedule::command('leases:expire --notify-days=3')
    ->dailyAt('18:00')
    ->timezone('Africa/Dar_es_Salaam')
    ->withoutOverlapping();