<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Convocatoria extends Model
{
    use HasFactory;

    protected $table = 'convocatorias';

    protected $fillable = ['organizacion_id', 'titulo', 'descripcion', 'categoria', 'lugar', 'fecha', 'cupos', 'estado', 'coordinador_id'];

    public const CATEGORIAS = ['Medio ambiente', 'Educación', 'Salud', 'Ayuda social'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function organizacion(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizacion_id');
    }

    public function coordinador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coordinador_id');
    }

    public function postulaciones(): HasMany
    {
        return $this->hasMany(Postulacion::class);
    }

    /** Convocatorias que todavía reciben postulaciones. */
    public function scopeAbiertas(Builder $consulta): Builder
    {
        return $consulta->where('estado', 'abierta')->whereDate('fecha', '>=', now()->toDateString());
    }

    /** Búsqueda por texto (título o lugar) y por categoría. */
    public function scopeBuscar(Builder $consulta, ?string $texto, ?string $categoria): Builder
    {
        if ($texto) {
            $consulta->where(function (Builder $q) use ($texto) {
                $q->where('titulo', 'like', "%{$texto}%")->orWhere('lugar', 'like', "%{$texto}%");
            });
        }
        if ($categoria) {
            $consulta->where('categoria', $categoria);
        }

        return $consulta;
    }

    /** Cupos que quedan (las postulaciones rechazadas no ocupan cupo). */
    public function cuposDisponibles(): int
    {
        $ocupados = $this->postulaciones()->where('estado', '!=', 'rechazada')->count();

        return max(0, $this->cupos - $ocupados);
    }

    /** Voluntarios aprobados que deben asistir a la actividad. */
    public function aprobados()
    {
        return $this->postulaciones()->where('estado', 'aprobada')->with('voluntario');
    }

    /**
     * Una convocatoria está abierta si su estado es 'abierta' y la fecha no pasó.
     *
     * @return bool
     */
    public function estaAbierta(): bool
    {
        return $this->estado === 'abierta' && $this->fecha->gte(now()->startOfDay());
    }

    /**
     * Datos del reporte de voluntarios por actividad, asistencia y horas.
     *
     * @param  int|null  $organizacionId  Si se indica, solo las convocatorias de esa organización
     * @param  string|null  $estado  Filtra por estado de la convocatoria
     * @return \Illuminate\Support\Collection  Una fila por convocatoria
     */
    public static function reporte(?int $organizacionId = null, ?string $estado = null)
    {
        return self::with('organizacion')
            ->withCount([
                'postulaciones as postulantes',
                'postulaciones as aprobados' => fn ($q) => $q->where('estado', 'aprobada'),
                'postulaciones as asistentes' => fn ($q) => $q->where('asistio', true),
            ])
            ->withSum('postulaciones as horas', 'horas')
            ->when($organizacionId, fn ($q) => $q->where('organizacion_id', $organizacionId))
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->orderBy('fecha')
            ->get();
    }
}
