<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('hotel:stock-alerts')->dailyAt('08:00');
Schedule::command('hotel:update-room-statuses')->daily();
Schedule::command('hotel:monthly-report')->monthlyOn(1, '06:00');
