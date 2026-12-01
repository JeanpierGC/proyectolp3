<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Postulacion extends Model
{
    protected $table = 'postulaciones';

    protected $fillable = ['convocatoria_id', 'user_id', 'motivo', 'disponibilidad', 'estado', 'asistio', 'horas', 'codigo_constancia'];

    public const DISPONIBILIDADES = ['Mañanas', 'Tardes', 'Fines de semana'];

    public function convocatoria(): BelongsTo
    {
        return $this->belongsTo(Convocatoria::class);
    }

    public function voluntario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Registra la postulación de un voluntario aplicando las reglas del negocio.
     * Si no se cumple alguna regla lanza DomainException con el mensaje para el usuario.
     */
    public static function registrar(User $voluntario, Convocatoria $convocatoria, array $datos): self
    {
        if (! $convocatoria->estaAbierta()) {
            throw new DomainException('Esta convocatoria ya no está abierta.');
        }

        if ($convocatoria->postulaciones()->where('user_id', $voluntario->id)->exists()) {
            throw new DomainException('Ya postulaste a esta convocatoria.');
        }

        if ($convocatoria->cuposDisponibles() < 1) {
            throw new DomainException('Ya no quedan cupos disponibles.');
        }

        return self::create([
            'convocatoria_id' => $convocatoria->id,
            'user_id' => $voluntario->id,
            'motivo' => $datos['motivo'],
            'disponibilidad' => $datos['disponibilidad'],
            'estado' => 'pendiente',
        ]);
    }

    /**
     * El coordinador aprueba o rechaza una postulación pendiente.
     *
     * @param  string  $decision  'aprobada' o 'rechazada'
     */
    public function evaluar(string $decision): void
    {
        if ($this->estado !== 'pendiente') {
            throw new DomainException('Esta postulación ya fue evaluada.');
        }

        if ($decision === 'aprobada' && $this->convocatoria->estado === 'finalizada') {
            throw new DomainException('La actividad ya finalizó.');
        }

        $this->update(['estado' => $decision]);

        Notificacion::avisar($this->voluntario, 'Tu postulación a "'.$this->convocatoria->titulo.'" fue '.$decision.'.');
    }

    /** Solo se puede retirar una postulación que aún está pendiente. */
    public function retirar(): void
    {
        if ($this->estado !== 'pendiente') {
            throw new DomainException('Solo puedes retirar postulaciones pendientes.');
        }

        $this->delete();
    }
}
