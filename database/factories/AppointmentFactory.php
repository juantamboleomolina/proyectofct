<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // 1. Generar una fecha aleatoria dentro de los próximos 14 días
        // Empezamos mañana para no crear citas en el pasado
        $date = Carbon::tomorrow()->addDays(rand(0, 14));

        // 2. Establecer una hora comercial aleatoria (entre las 09:00 y las 20:00)
        // Ponemos los minutos y segundos a 0 para que sean horas en punto
        $date->setTime(rand(9, 20), 0, 0);

        // 3. Decidir aleatoriamente si este hueco ya está "cogido" (20% de probabilidad)
        $isReserved = $this->faker->boolean(20);

        return [
            'start_time' => $date,
            'is_reserved' => $isReserved,
            // Si está reservada, inventamos un móvil. Si no, lo dejamos null.
            'student_phone' => $isReserved ? $this->faker->mobileNumber() : null,
        ];
    }

    /**
     * Estado personalizado: Para forzar que la cita esté LIBRE
     * Uso: Appointment::factory()->available()->create();
     */
    public function available()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_reserved' => false,
                'student_phone' => null,
            ];
        });
    }

    /**
     * Estado personalizado: Para forzar que la cita esté OCUPADA
     * Uso: Appointment::factory()->reserved()->create();
     */
    public function reserved()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_reserved' => true,
                'student_phone' => '600123456', // Teléfono de prueba fijo o aleatorio
            ];
        });
    }
}
