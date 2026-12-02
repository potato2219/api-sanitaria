<?php

use App\Enums\UserRole;
use App\Models\MedicalHistory;
use App\Models\User;
use Database\Seeders\SaludSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('seeds at least one doctor and two patients with test data', function () {
    $this->seed(SaludSeeder::class);

    expect(User::where('rol', UserRole::Medico->value)->count())->toBeGreaterThanOrEqual(1);
    expect(User::where('rol', UserRole::Paciente->value)->count())->toBeGreaterThanOrEqual(2);
    expect(MedicalHistory::count())->toBeGreaterThanOrEqual(3);
});

it('registers a user and returns a unique api token with unified json structure', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Ana Torres',
        'email' => 'ana@paciente.es',
        'password' => 'secret123',
        'peso' => 65.5,
        'altura' => 170,
        'alergias' => 'Polen',
    ]);

    $response->assertCreated()
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user' => ['id', 'name', 'email', 'rol', 'datos_biometricos'],
                'token',
            ],
        ])
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.user.rol', 'paciente')
        ->assertJsonPath('data.user.datos_biometricos.peso', 65.5);

    $this->assertDatabaseHas('users', ['email' => 'ana@paciente.es', 'rol' => 'paciente']);
    expect(User::where('email', 'ana@paciente.es')->first()->apiTokens()->count())->toBe(1);
});

it('logs in with valid credentials and rejects invalid credentials', function () {
    $user = User::factory()->paciente()->create([
        'email' => 'login@paciente.es',
        'password' => 'password123',
    ]);

    $this->postJson('/api/login', [
        'email' => 'login@paciente.es',
        'password' => 'wrong-password',
    ])
        ->assertUnauthorized()
        ->assertJson([
            'success' => false,
            'data' => null,
        ]);

    $response = $this->postJson('/api/login', [
        'email' => 'login@paciente.es',
        'password' => 'password123',
    ]);

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.user.id', $user->id);

    expect($response->json('data.token'))->toBeString()->not->toBeEmpty();
});

it('rejects private routes without a valid token and accepts token via header or parameter', function () {
    $paciente = User::factory()->paciente()->create();
    $token = $paciente->createApiToken();

    $this->getJson('/api/paciente/datos')
        ->assertUnauthorized()
        ->assertJsonPath('success', false);

    $this->withHeader('Authorization', 'Bearer invalid-token')
        ->getJson('/api/paciente/datos')
        ->assertUnauthorized()
        ->assertJsonPath('success', false);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson('/api/paciente/datos')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.id', $paciente->id);

    $this->withHeader('X-API-TOKEN', $token)
        ->getJson('/api/paciente/datos')
        ->assertOk()
        ->assertJsonPath('success', true);

    $this->getJson("/api/paciente/datos?token={$token}")
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.id', $paciente->id);
});

it('forbids patients from accessing doctor routes', function () {
    $paciente = User::factory()->paciente()->create();
    $token = $paciente->createApiToken();

    $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson("/api/medico/pacientes/{$paciente->id}")
        ->assertForbidden()
        ->assertJsonPath('success', false);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson("/api/medico/pacientes/{$paciente->id}/historial", [
            'fecha' => '2026-12-01',
            'diagnostico' => 'Prueba',
            'tratamiento' => 'Reposo',
        ])
        ->assertForbidden()
        ->assertJsonPath('success', false);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->putJson("/api/medico/pacientes/{$paciente->id}/alergias", [
            'alergias' => 'Ninguna',
        ])
        ->assertForbidden()
        ->assertJsonPath('success', false);
});

it('allows a patient to view medical data and update weight or height', function () {
    $medico = User::factory()->medico()->create();
    $paciente = User::factory()->paciente()->create([
        'peso' => 70.0,
        'altura' => 175.0,
    ]);
    MedicalHistory::factory()->create([
        'paciente_id' => $paciente->id,
        'medico_id' => $medico->id,
        'diagnostico' => 'Migraña tensional',
    ]);
    $token = $paciente->createApiToken();

    $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson('/api/paciente/datos')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.historial_medico.0.diagnostico', 'Migraña tensional');

    $this->withHeader('Authorization', "Bearer {$token}")
        ->putJson('/api/paciente/biometria', [
            'peso' => 72.4,
            'altura' => 176.0,
        ])
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.datos_biometricos.peso', 72.4)
        ->assertJsonPath('data.datos_biometricos.altura', 176);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->patchJson('/api/paciente/biometria', [])
        ->assertUnprocessable()
        ->assertJsonPath('success', false);
});

it('allows a doctor to inspect patients, add medical history, and update allergies', function () {
    $medico = User::factory()->medico()->create();
    $paciente = User::factory()->paciente()->create(['alergias' => 'Polen']);
    $token = $medico->createApiToken();

    $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson('/api/medico/pacientes')
        ->assertOk()
        ->assertJsonPath('success', true);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson("/api/medico/pacientes/{$paciente->id}/historial", [
            'fecha' => '2026-12-01',
            'diagnostico' => 'Lumbalgia aguda',
            'tratamiento' => 'Fisioterapia y analgésicos',
            'observaciones' => 'Seguimiento en 10 días',
        ])
        ->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.diagnostico', 'Lumbalgia aguda')
        ->assertJsonPath('data.medico.id', $medico->id);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->putJson("/api/medico/pacientes/{$paciente->id}/alergias", [
            'alergias' => 'Polen, Penicilina',
        ])
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.datos_biometricos.alergias', 'Polen, Penicilina');

    $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson("/api/medico/pacientes/{$paciente->id}")
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.datos_biometricos.alergias', 'Polen, Penicilina')
        ->assertJsonPath('data.historial_medico.0.diagnostico', 'Lumbalgia aguda');

    $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson("/api/medico/pacientes/{$medico->id}")
        ->assertNotFound()
        ->assertJsonPath('success', false);
});

it('revokes token on logout', function () {
    $paciente = User::factory()->paciente()->create();
    $token = $paciente->createApiToken();

    $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/logout')
        ->assertOk()
        ->assertJsonPath('success', true);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson('/api/paciente/datos')
        ->assertUnauthorized()
        ->assertJsonPath('success', false);
});
