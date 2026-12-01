<?php

namespace Tests\Feature;

use App\Models\Convocatoria;
use App\Models\Habilidad;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModulosHito3Test extends TestCase
{
    use RefreshDatabase;

    private function usuario(string $rol, array $extra = []): User
    {
        return User::factory()->create(['rol' => $rol] + $extra);
    }

    private function postulacion(Convocatoria $c, ?User $v = null, string $estado = 'pendiente'): Postulacion
    {
        return Postulacion::create([
            'convocatoria_id' => $c->id, 'user_id' => ($v ?? $this->usuario('voluntario'))->id,
            'motivo' => 'Quiero ayudar en la actividad.', 'disponibilidad' => 'Tardes', 'estado' => $estado,
        ]);
    }

    // ---------- Organización ----------

    public function test_organizacion_validada_publica_una_convocatoria(): void
    {
        $org = $this->usuario('organizacion');

        $this->actingAs($org)->post('/organizacion/convocatorias/nueva', [
            'titulo' => 'Siembra en el cerro', 'descripcion' => 'Plantar árboles nativos.', 'categoria' => 'Medio ambiente',
            'lugar' => 'Cerro Amarilis', 'fecha' => now()->addDays(5)->toDateString(), 'cupos' => 20,
        ])->assertRedirect('/organizacion/convocatorias');

        $this->assertDatabaseHas('convocatorias', ['titulo' => 'Siembra en el cerro', 'organizacion_id' => $org->id, 'estado' => 'abierta']);
    }

    public function test_organizacion_pendiente_no_puede_publicar(): void
    {
        $org = $this->usuario('organizacion', ['estado_validacion' => 'pendiente']);

        $this->actingAs($org)->post('/organizacion/convocatorias/nueva', [
            'titulo' => 'X', 'descripcion' => 'Y', 'categoria' => 'Salud', 'lugar' => 'Z',
            'fecha' => now()->addDays(5)->toDateString(), 'cupos' => 5,
        ])->assertSessionHasErrors('convocatoria');

        $this->assertDatabaseCount('convocatorias', 0);
    }

    public function test_publicar_valida_los_campos_y_la_fecha_futura(): void
    {
        $this->actingAs($this->usuario('organizacion'))->post('/organizacion/convocatorias/nueva', [
            'titulo' => '', 'fecha' => now()->subDay()->toDateString(), 'cupos' => 0,
        ])->assertSessionHasErrors(['titulo', 'descripcion', 'categoria', 'lugar', 'fecha', 'cupos']);
    }

    public function test_organizacion_edita_y_cierra_solo_sus_convocatorias(): void
    {
        $org = $this->usuario('organizacion');
        $propia = Convocatoria::factory()->create(['organizacion_id' => $org->id, 'titulo' => 'Mi actividad']);
        $ajena = Convocatoria::factory()->create();

        $this->actingAs($org)->put("/organizacion/convocatorias/{$propia->id}", [
            'titulo' => 'Mi actividad editada', 'descripcion' => 'Nueva descripción', 'categoria' => 'Salud',
            'lugar' => 'Huánuco', 'fecha' => now()->addDays(3)->toDateString(), 'cupos' => 8,
        ])->assertRedirect('/organizacion/convocatorias');
        $this->assertDatabaseHas('convocatorias', ['id' => $propia->id, 'titulo' => 'Mi actividad editada']);

        $this->actingAs($org)->patch("/organizacion/convocatorias/{$propia->id}/cerrar");
        $this->assertSame('cerrada', $propia->fresh()->estado);

        $this->actingAs($org)->patch("/organizacion/convocatorias/{$ajena->id}/cerrar")->assertForbidden();
        $this->assertSame('abierta', $ajena->fresh()->estado);
    }

    public function test_registro_de_organizacion_exige_ruc_y_queda_pendiente(): void
    {
        $base = ['name' => 'ONG Nueva', 'email' => 'ong@prueba.test', 'password' => 'password123', 'password_confirmation' => 'password123', 'rol' => 'organizacion'];

        $this->post('/registro', $base)->assertSessionHasErrors('ruc');

        $this->post('/registro', $base + ['ruc' => '20123456789'])->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['email' => 'ong@prueba.test', 'estado_validacion' => 'pendiente', 'ruc' => '20123456789']);
    }

    // ---------- Coordinador ----------

    public function test_coordinador_aprueba_y_rechaza_postulaciones_pendientes(): void
    {
        $coord = $this->usuario('coordinador');
        $c = Convocatoria::factory()->create(['coordinador_id' => $coord->id]);
        $p1 = $this->postulacion($c);
        $p2 = $this->postulacion($c);

        $this->actingAs($coord)->patch("/coordinador/postulaciones/{$p1->id}", ['decision' => 'aprobada'])->assertSessionHas('ok');
        $this->actingAs($coord)->patch("/coordinador/postulaciones/{$p2->id}", ['decision' => 'rechazada'])->assertSessionHas('ok');

        $this->assertSame('aprobada', $p1->fresh()->estado);
        $this->assertSame('rechazada', $p2->fresh()->estado);

        // una postulación ya evaluada no se puede volver a evaluar
        $this->actingAs($coord)->patch("/coordinador/postulaciones/{$p1->id}", ['decision' => 'rechazada'])->assertSessionHasErrors('postulacion');
        $this->assertSame('aprobada', $p1->fresh()->estado);
    }

    public function test_el_listado_del_coordinador_se_filtra_por_estado(): void
    {
        $coord = $this->usuario('coordinador');
        $c = Convocatoria::factory()->create(['coordinador_id' => $coord->id]);
        $this->postulacion($c, $this->usuario('voluntario', ['name' => 'Pendiente Pérez']), 'pendiente');
        $this->postulacion($c, $this->usuario('voluntario', ['name' => 'Aprobado Alva']), 'aprobada');

        $this->actingAs($coord)->get('/coordinador/postulaciones?estado=pendiente')
            ->assertSee('Pendiente Pérez')->assertDontSee('Aprobado Alva');
    }

    public function test_asistencia_guarda_horas_y_finaliza_la_actividad(): void
    {
        $coord = $this->usuario('coordinador');
        $c = Convocatoria::factory()->create(['fecha' => now()->toDateString(), 'coordinador_id' => $coord->id]);
        $vino = $this->postulacion($c, null, 'aprobada');
        $falto = $this->postulacion($c, null, 'aprobada');

        $this->actingAs($coord)->post("/coordinador/asistencia/{$c->id}", [
            'asistio' => [$vino->id => 1], 'horas' => [$vino->id => 4],
        ])->assertRedirect('/coordinador/asistencia');

        $this->assertTrue((bool) $vino->fresh()->asistio);
        $this->assertSame(4, $vino->fresh()->horas);
        $this->assertFalse((bool) $falto->fresh()->asistio);
        $this->assertSame('finalizada', $c->fresh()->estado);
    }

    public function test_asistencia_exige_horas_y_no_se_registra_antes_de_la_fecha(): void
    {
        $coord = $this->usuario('coordinador');
        $hoy = Convocatoria::factory()->create(['fecha' => now()->toDateString(), 'coordinador_id' => $coord->id]);
        $p = $this->postulacion($hoy, null, 'aprobada');

        $this->actingAs($coord)->post("/coordinador/asistencia/{$hoy->id}", ['asistio' => [$p->id => 1]])
            ->assertSessionHasErrors("horas.{$p->id}");

        $futura = Convocatoria::factory()->create(['fecha' => now()->addDays(4)->toDateString(), 'coordinador_id' => $coord->id]);
        $this->postulacion($futura, null, 'aprobada');
        $this->actingAs($coord)->post("/coordinador/asistencia/{$futura->id}", [])->assertSessionHasErrors('asistencia');
        $this->assertSame('abierta', $futura->fresh()->estado);
    }

    // ---------- Administrador ----------

    public function test_admin_valida_y_rechaza_organizaciones(): void
    {
        $admin = $this->usuario('admin');
        $o1 = $this->usuario('organizacion', ['estado_validacion' => 'pendiente']);
        $o2 = $this->usuario('organizacion', ['estado_validacion' => 'pendiente']);

        $this->actingAs($admin)->patch("/admin/organizaciones/{$o1->id}", ['decision' => 'validada'])->assertSessionHas('ok');
        $this->actingAs($admin)->patch("/admin/organizaciones/{$o2->id}", ['decision' => 'rechazada'])->assertSessionHas('ok');

        $this->assertTrue($o1->fresh()->estaValidada());
        $this->assertSame('rechazada', $o2->fresh()->estado_validacion);
    }

    public function test_admin_agrega_y_elimina_habilidades_sin_repetir(): void
    {
        $admin = $this->usuario('admin');

        $this->actingAs($admin)->post('/admin/habilidades', ['nombre' => 'Cocina', 'categoria' => 'Otros'])->assertSessionHas('ok');
        $this->assertDatabaseHas('habilidades', ['nombre' => 'Cocina']);

        $this->actingAs($admin)->post('/admin/habilidades', ['nombre' => 'Cocina', 'categoria' => 'Otros'])->assertSessionHasErrors('nombre');
        $this->actingAs($admin)->post('/admin/habilidades', ['nombre' => '', 'categoria' => 'Nada'])->assertSessionHasErrors(['nombre', 'categoria']);

        $this->actingAs($admin)->delete('/admin/habilidades/'.Habilidad::first()->id)->assertSessionHas('ok');
        $this->assertDatabaseCount('habilidades', 0);
    }

    // ---------- Constancias ----------

    public function test_el_voluntario_ve_solo_sus_constancias_y_no_las_ajenas(): void
    {
        $yo = $this->usuario('voluntario');
        $otro = $this->usuario('voluntario');
        $c = Convocatoria::factory()->create(['titulo' => 'Actividad con constancia']);
        $mia = Postulacion::create(['convocatoria_id' => $c->id, 'user_id' => $yo->id, 'motivo' => 'x', 'disponibilidad' => 'Tardes', 'estado' => 'aprobada', 'asistio' => true, 'horas' => 5]);
        $ajena = Postulacion::create(['convocatoria_id' => $c->id, 'user_id' => $otro->id, 'motivo' => 'x', 'disponibilidad' => 'Tardes', 'estado' => 'aprobada', 'asistio' => true, 'horas' => 3]);
        $sinAsistir = Postulacion::create(['convocatoria_id' => Convocatoria::factory()->create()->id, 'user_id' => $yo->id, 'motivo' => 'x', 'disponibilidad' => 'Tardes', 'estado' => 'aprobada', 'asistio' => false]);

        $this->actingAs($yo)->get('/voluntario/constancias')->assertSee('Actividad con constancia')->assertSee('5');
        $this->actingAs($yo)->get("/voluntario/constancias/{$mia->id}")->assertOk()->assertSee('Constancia de voluntariado');
        $this->actingAs($yo)->get("/voluntario/constancias/{$ajena->id}")->assertForbidden();
        $this->actingAs($yo)->get("/voluntario/constancias/{$sinAsistir->id}")->assertNotFound();
    }

    // ---------- Control de acceso ----------

    public function test_cada_modulo_rechaza_a_los_otros_roles(): void
    {
        $voluntario = $this->usuario('voluntario');

        foreach (['/organizacion/convocatorias', '/coordinador/postulaciones', '/coordinador/asistencia', '/admin/organizaciones', '/admin/habilidades'] as $ruta) {
            $this->actingAs($voluntario)->get($ruta)->assertForbidden();
        }
    }
}
