<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'name', 'token', 'last_used_at', 'expires_at'])]
#[Hidden(['token'])]
class ApiToken extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_used_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Usuario propietario del token.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Busca un token válido (existente y no expirado) a partir del token en texto plano.
     */
    public static function findValidToken(string $plainTextToken): ?self
    {
        if ($plainTextToken === '') {
            return null;
        }

        $token = static::query()
            ->with('user')
            ->where('token', hash('sha256', $plainTextToken))
            ->first();

        if (! $token || ! $token->user) {
            return null;
        }

        if ($token->expires_at !== null && $token->expires_at->isPast()) {
            return null;
        }

        return $token;
    }
}
