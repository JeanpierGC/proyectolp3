<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notificacion extends Model
{
    protected $table = 'notificaciones';

    protected $fillable = ['user_id', 'mensaje', 'leida'];

    protected function casts(): array
    {
        return ['leida' => 'boolean'];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Crea un aviso dentro de la plataforma para un usuario.
     *
     * @param  User  $usuario  Quién recibe el aviso
     * @param  string  $mensaje  Texto que verá en su bandeja
     * @return self
     */
    public static function avisar(User $usuario, string $mensaje): self
    {
        return self::create(['user_id' => $usuario->id, 'mensaje' => $mensaje]);
    }
}
