<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'rol', 'dni', 'telefono', 'distrito', 'habilidades', 'disponibilidad'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Tipos de usuario que existen en el sistema
    public const ROLES = ['admin', 'organizacion', 'coordinador', 'voluntario'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'habilidades' => 'array',
        ];
    }

    public function tieneRol(string ...$roles): bool
    {
        return in_array($this->rol, $roles, true);
    }

    public function postulaciones(): HasMany
    {
        return $this->hasMany(Postulacion::class);
    }

    /** Números del panel del voluntario (se calculan con la base de datos). */
    public function resumenVoluntario(): array
    {
        $mias = $this->postulaciones();

        return [
            ['titulo' => 'Postulaciones enviadas', 'valor' => (clone $mias)->count()],
            ['titulo' => 'Pendientes', 'valor' => (clone $mias)->where('estado', 'pendiente')->count()],
            ['titulo' => 'Aprobadas', 'valor' => (clone $mias)->where('estado', 'aprobada')->count()],
            ['titulo' => 'Convocatorias abiertas', 'valor' => Convocatoria::abiertas()->count()],
        ];
    }
}
