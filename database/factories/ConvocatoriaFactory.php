<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConvocatoriaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'organizacion_id' => User::factory()->state(['rol' => 'organizacion']),
            'titulo' => fake()->sentence(3),
            'descripcion' => fake()->paragraph(),
            'categoria' => 'Medio ambiente',
            'lugar' => 'Huánuco',
            'fecha' => now()->addDays(7)->toDateString(),
            'cupos' => 5,
            'estado' => 'abierta',
        ];
    }
}
