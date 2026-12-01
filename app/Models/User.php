<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'rol', 'dni', 'telefono', 'distrito', 'habilidades', 'disponibilidad', 'ruc', 'estado_validacion', 'organizacion_id', 'descripcion'])]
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

    /**
     * Indica si el usuario tiene alguno de los roles dados.
     *
     * @param  string  ...$roles  Roles permitidos
     * @return bool
     */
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

    // ---------- Organización ----------

    public function convocatorias(): HasMany
    {
        return $this->hasMany(Convocatoria::class, 'organizacion_id');
    }

    /** Solo las organizaciones validadas por el administrador pueden publicar. */
    public function estaValidada(): bool
    {
        return $this->estado_validacion === 'validada';
    }

    public function resumenOrganizacion(): array
    {
        $ids = $this->convocatorias()->pluck('id');

        return [
            ['titulo' => 'Convocatorias abiertas', 'valor' => $this->convocatorias()->where('estado', 'abierta')->count()],
            ['titulo' => 'Postulaciones recibidas', 'valor' => Postulacion::whereIn('convocatoria_id', $ids)->count()],
            ['titulo' => 'Voluntarios aprobados', 'valor' => Postulacion::whereIn('convocatoria_id', $ids)->where('estado', 'aprobada')->count()],
            ['titulo' => 'Actividades finalizadas', 'valor' => $this->convocatorias()->where('estado', 'finalizada')->count()],
        ];
    }

    /** Coordinadores que registró esta organización. */
    public function coordinadores(): HasMany
    {
        return $this->hasMany(self::class, 'organizacion_id')->where('rol', 'coordinador');
    }

    /** Organización a la que pertenece un coordinador. */
    public function organizacion(): BelongsTo
    {
        return $this->belongsTo(self::class, 'organizacion_id');
    }

    // ---------- Coordinador y administrador ----------

    /** Convocatorias que la organización asignó a este coordinador. */
    public function convocatoriasAsignadas(): HasMany
    {
        return $this->hasMany(Convocatoria::class, 'coordinador_id');
    }

    /** Avisos de la bandeja del usuario. */
    public function notificaciones(): HasMany
    {
        return $this->hasMany(Notificacion::class)->latest();
    }

    /** Cantidad de avisos sin leer (se muestra en el menú). */
    public function avisosSinLeer(): int
    {
        return $this->notificaciones()->where('leida', false)->count();
    }

    /** Números del panel del coordinador: solo cuentan sus convocatorias asignadas. */
    public function resumenCoordinador(): array
    {
        $ids = $this->convocatoriasAsignadas()->pluck('id');

        return [
            ['titulo' => 'Postulaciones pendientes', 'valor' => Postulacion::whereIn('convocatoria_id', $ids)->where('estado', 'pendiente')->count()],
            ['titulo' => 'Voluntarios aprobados', 'valor' => Postulacion::whereIn('convocatoria_id', $ids)->where('estado', 'aprobada')->count()],
            ['titulo' => 'Actividades por finalizar', 'valor' => $this->convocatoriasAsignadas()->where('estado', '!=', 'finalizada')->whereHas('postulaciones', fn ($q) => $q->where('estado', 'aprobada'))->count()],
            ['titulo' => 'Horas registradas', 'valor' => (int) Postulacion::whereIn('convocatoria_id', $ids)->sum('horas')],
        ];
    }

    public static function resumenAdmin(): array
    {
        return [
            ['titulo' => 'Organizaciones por validar', 'valor' => self::where('rol', 'organizacion')->where('estado_validacion', 'pendiente')->count()],
            ['titulo' => 'Organizaciones validadas', 'valor' => self::where('rol', 'organizacion')->where('estado_validacion', 'validada')->count()],
            ['titulo' => 'Voluntarios registrados', 'valor' => self::where('rol', 'voluntario')->count()],
            ['titulo' => 'Convocatorias publicadas', 'valor' => Convocatoria::count()],
        ];
    }

    // ---------- Voluntario ----------

    /** Postulaciones con asistencia confirmada: dan derecho a constancia. */
    public function constancias()
    {
        return $this->postulaciones()->where('asistio', true)->with('convocatoria.organizacion');
    }
}
