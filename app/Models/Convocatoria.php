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

    protected $fillable = ['organizacion_id', 'titulo', 'descripcion', 'categoria', 'lugar', 'fecha', 'cupos', 'estado'];

    public const CATEGORIAS = ['Medio ambiente', 'Educación', 'Salud', 'Ayuda social'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function organizacion(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizacion_id');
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
}
