<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Carbon\CarbonInterface;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable([
    'name',
    'email',
    'password',
    'rol',
    'dni',
    'fecha_nacimiento',
    'telefono',
    'peso',
    'altura',
    'alergias',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'rol' => UserRole::class,
            'fecha_nacimiento' => 'date',
            'peso' => 'float',
            'altura' => 'float',
        ];
    }

    /**
     * Tokens asociados al usuario para acceso a la API.
     *
     * @return HasMany<ApiToken, $this>
     */
    public function apiTokens(): HasMany
    {
        return $this->hasMany(ApiToken::class);
    }

    /**
     * Entradas del historial médico del usuario como paciente.
     *
     * @return HasMany<MedicalHistory, $this>
     */
    public function medicalHistories(): HasMany
    {
        return $this->hasMany(MedicalHistory::class, 'paciente_id')->latest('fecha')->latest('id');
    }

    /**
     * Entradas médicas registradas por este usuario como médico.
     *
     * @return HasMany<MedicalHistory, $this>
     */
    public function attendedHistories(): HasMany
    {
        return $this->hasMany(MedicalHistory::class, 'medico_id')->latest('fecha')->latest('id');
    }

    /**
     * Genera y persiste un nuevo token único para el usuario y devuelve el valor en texto plano.
     */
    public function createApiToken(string $name = 'api-token', ?CarbonInterface $expiresAt = null): string
    {
        $plainTextToken = Str::random(64);

        $this->apiTokens()->create([
            'name' => $name,
            'token' => hash('sha256', $plainTextToken),
            'expires_at' => $expiresAt,
        ]);

        return $plainTextToken;
    }

    public function isMedico(): bool
    {
        return $this->rol === UserRole::Medico;
    }

    public function isPaciente(): bool
    {
        return $this->rol === UserRole::Paciente;
    }

    /**
     * Filtra usuarios con rol de paciente.
     *
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopePacientes(Builder $query): Builder
    {
        return $query->where('rol', UserRole::Paciente->value);
    }
}
