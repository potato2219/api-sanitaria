<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\MedicalHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SaludSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $medico = User::updateOrCreate(
            ['email' => 'medico@salud.es'],
            [
                'name' => 'Dra. Laura Martínez',
                'password' => Hash::make('password123'),
                'rol' => UserRole::Medico,
                'dni' => '12345678A',
                'fecha_nacimiento' => '1980-03-15',
                'telefono' => '600000001',
                'peso' => null,
                'altura' => null,
                'alergias' => null,
            ]
        );

        $paciente1 = User::updateOrCreate(
            ['email' => 'carlos@paciente.es'],
            [
                'name' => 'Carlos García López',
                'password' => Hash::make('password123'),
                'rol' => UserRole::Paciente,
                'dni' => '87654321B',
                'fecha_nacimiento' => '1990-05-14',
                'telefono' => '600111222',
                'peso' => 78.50,
                'altura' => 178.00,
                'alergias' => 'Penicilina, Polen',
            ]
        );

        $paciente2 = User::updateOrCreate(
            ['email' => 'maria@paciente.es'],
            [
                'name' => 'María Rodríguez Sánchez',
                'password' => Hash::make('password123'),
                'rol' => UserRole::Paciente,
                'dni' => '11223344C',
                'fecha_nacimiento' => '1985-11-22',
                'telefono' => '600333444',
                'peso' => 62.00,
                'altura' => 165.00,
                'alergias' => 'Ninguna conocida',
            ]
        );

        if ($paciente1->medicalHistories()->doesntExist()) {
            MedicalHistory::create([
                'paciente_id' => $paciente1->id,
                'medico_id' => $medico->id,
                'fecha' => '2026-01-15',
                'diagnostico' => 'Faringitis aguda',
                'tratamiento' => 'Paracetamol 650mg cada 8 horas durante 5 días e hidratación.',
                'observaciones' => 'Evitar betalactámicos por alergia a la penicilina.',
            ]);

            MedicalHistory::create([
                'paciente_id' => $paciente1->id,
                'medico_id' => $medico->id,
                'fecha' => '2026-06-10',
                'diagnostico' => 'Rinitis alérgica estacional',
                'tratamiento' => 'Antihistamínico oral diario (Loratadina 10mg) durante 15 días.',
                'observaciones' => 'Control en consulta tras finalizar tratamiento.',
            ]);
        }

        if ($paciente2->medicalHistories()->doesntExist()) {
            MedicalHistory::create([
                'paciente_id' => $paciente2->id,
                'medico_id' => $medico->id,
                'fecha' => '2026-03-20',
                'diagnostico' => 'Revisión médica anual',
                'tratamiento' => 'Sin tratamiento farmacológico. Mantener dieta equilibrada.',
                'observaciones' => 'Analítica general dentro de parámetros normales.',
            ]);
        }
    }
}
