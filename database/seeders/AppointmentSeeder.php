<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use Carbon\Carbon;

class AppointmentSeeder extends Seeder
{
    public function run()
    {
        // Vamos a crear huecos para MAÑANA
        $tomorrow = Carbon::tomorrow();

        // Hueco a las 10:00 (Libre)
        Appointment::create([
            'start_time' => $tomorrow->copy()->setHour(10)->setMinute(0),
            'is_reserved' => false
        ]);

        // Hueco a las 11:00 (Libre)
        Appointment::create([
            'start_time' => $tomorrow->copy()->setHour(11)->setMinute(0),
            'is_reserved' => false
        ]);

        // Hueco a las 12:00 (YA RESERVADO por alguien, para probar que no se muestra)
        Appointment::create([
            'start_time' => $tomorrow->copy()->setHour(12)->setMinute(0),
            'is_reserved' => true,
            'student_phone' => '600000000'
        ]);

        // Hueco a las 17:00 (Libre)
        Appointment::create([
            'start_time' => $tomorrow->copy()->setHour(17)->setMinute(0),
            'is_reserved' => false
        ]);
    }
}
