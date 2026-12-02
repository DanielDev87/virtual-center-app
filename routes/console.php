<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Comandos de consola y tareas programadas
|--------------------------------------------------------------------------
|
| Los comandos de app/Console/Commands se registran automáticamente.
| Aquí se definen los comandos basados en closures y el horario de tareas.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('tickets:notify-overdue')->hourly()->withoutOverlapping();
Schedule::command('tickets:escalate-sla')->hourly()->withoutOverlapping();
