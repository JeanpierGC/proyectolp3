<?php

namespace Tests\Feature;

use App\Models\Convocatoria;
use App\Models\Habilidad;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuloVoluntarioTest extends TestCase
{
    use RefreshDatabase;

    private function voluntario(): User
    {
        return User::factory()->create(['rol' => 'voluntario']);
    }

    public function test_el_listado_muestra_convocatorias_abiertas_desde_la_base_de_datos(): void
    {
        Convocatoria::factory()->create(['titulo' => 'Limpieza de prueba']);
        Convocatoria::factory()->create(['titulo' => 'Actividad cerrada', 'estado' => 'cerrada']);

        $this->actingAs($this->voluntario())->get('/voluntario/convocatorias')
            ->assertOk()
            ->assertSee('Limpieza de prueba')
            ->assertDontSee('Actividad cerrada');
    }

    public function test_el_listado_se_puede_filtrar_por_texto_y_categoria(): void
    {
        Convocatoria::factory()->create(['titulo' => 'Siembra de arbolitos', 'categoria' => 'Medio ambiente']);
        Convocatoria::factory()->create(['titulo' => 'Clases de refuerzo', 'categoria' => 'Educación']);
        $usuario = $this->voluntario();

        $this->actingAs($usuario)->get('/voluntario/convocatorias?texto=arbolitos')
            ->assertSee('Siembra de arbolitos')->assertDontSee('Clases de refuerzo');

        $this->actingAs($usuario)->get('/voluntario/convocatorias?categoria=Educación')
            ->assertSee('Clases de refuerzo')->assertDontSee('Siembra de arbolitos');
    }

    public function test_el_voluntario_puede_postular_y_se_guarda_en_la_base_de_datos(): void
    {
        $usuario = $this->voluntario();
        $convocatoria = Convocatoria::factory()->create();

        $this->actingAs($usuario)->post("/voluntario/convocatorias/{$convocatoria->id}/postular", [
            'motivo' => 'Quiero ayudar a mi comunidad en esta actividad.',
            'disponibilidad' => 'Tardes',
        ])->assertRedirect('/voluntario/postulaciones');

        $this->assertDatabaseHas('postulaciones', [
            'user_id' => $usuario->id,
            'convocatoria_id' => $convocatoria->id,
            'estado' => 'pendiente',
        ]);
    }

    public function test_postular_con_datos_vacios_muestra_errores_de_validacion(): void
    {
        $convocatoria = Convocatoria::factory()->create();

        $this->actingAs($this->voluntario())
            ->post("/voluntario/convocatorias/{$convocatoria->id}/postular", ['motivo' => 'corto'])
            ->assertSessionHasErrors(['motivo', 'disponibilidad']);

        $this->assertDatabaseCount('postulaciones', 0);
    }

    public function test_no_se_puede_postular_dos_veces_ni_a_una_convocatoria_cerrada_ni_sin_cupos(): void
    {
        $usuario = $this->voluntario();
        $datos = ['motivo' => 'Quiero ayudar a mi comunidad en esta actividad.', 'disponibilidad' => 'Mañanas'];

        $abierta = Convocatoria::factory()->create();
        $this->actingAs($usuario)->post("/voluntario/convocatorias/{$abierta->id}/postular", $datos);
        $this->actingAs($usuario)->post("/voluntario/convocatorias/{$abierta->id}/postular", $datos)
            ->assertSessionHasErrors('postulacion');
        $this->assertSame(1, Postulacion::count());

        $cerrada = Convocatoria::factory()->create(['estado' => 'cerrada']);
        $this->actingAs($usuario)->post("/voluntario/convocatorias/{$cerrada->id}/postular", $datos)
            ->assertSessionHasErrors('postulacion');

        $llena = Convocatoria::factory()->create(['cupos' => 1]);
        Postulacion::create(['convocatoria_id' => $llena->id, 'user_id' => $this->voluntario()->id, 'motivo' => 'x', 'disponibilidad' => 'Tardes']);
        $this->actingAs($usuario)->post("/voluntario/convocatorias/{$llena->id}/postular", $datos)
            ->assertSessionHasErrors('postulacion');
    }

    public function test_mis_postulaciones_solo_muestra_las_del_usuario_y_permite_retirar_las_pendientes(): void
    {
        $yo = $this->voluntario();
        $otro = $this->voluntario();
        $c1 = Convocatoria::factory()->create(['titulo' => 'Mi actividad']);
        $c2 = Convocatoria::factory()->create(['titulo' => 'Actividad ajena']);
        $mia = Postulacion::create(['convocatoria_id' => $c1->id, 'user_id' => $yo->id, 'motivo' => 'x', 'disponibilidad' => 'Tardes']);
        $ajena = Postulacion::create(['convocatoria_id' => $c2->id, 'user_id' => $otro->id, 'motivo' => 'x', 'disponibilidad' => 'Tardes']);

        $this->actingAs($yo)->get('/voluntario/postulaciones')
            ->assertSee('Mi actividad')->assertDontSee('Actividad ajena');

        $this->actingAs($yo)->delete("/voluntario/postulaciones/{$ajena->id}")->assertForbidden();
        $this->actingAs($yo)->delete("/voluntario/postulaciones/{$mia->id}")->assertSessionHas('ok');
        $this->assertDatabaseMissing('postulaciones', ['id' => $mia->id]);
    }

    public function test_no_se_puede_retirar_una_postulacion_ya_aprobada(): void
    {
        $yo = $this->voluntario();
        $c = Convocatoria::factory()->create();
        $p = Postulacion::create(['convocatoria_id' => $c->id, 'user_id' => $yo->id, 'motivo' => 'x', 'disponibilidad' => 'Tardes', 'estado' => 'aprobada']);

        $this->actingAs($yo)->delete("/voluntario/postulaciones/{$p->id}")->assertSessionHasErrors('postulacion');
        $this->assertDatabaseHas('postulaciones', ['id' => $p->id]);
    }

    public function test_el_perfil_se_guarda_y_se_vuelve_a_mostrar(): void
    {
        $usuario = $this->voluntario();
        Habilidad::create(['nombre' => 'Enseñanza', 'categoria' => 'Educación']);
        Habilidad::create(['nombre' => 'Fotografía', 'categoria' => 'Comunicación']);

        $this->actingAs($usuario)->post('/voluntario/perfil', [
            'dni' => '71234567', 'telefono' => '987654321', 'distrito' => 'Amarilis',
            'habilidades' => ['Enseñanza', 'Fotografía'], 'disponibilidad' => 'Fines de semana',
        ])->assertRedirect('/voluntario/perfil');

        $usuario->refresh();
        $this->assertSame('71234567', $usuario->dni);
        $this->assertSame(['Enseñanza', 'Fotografía'], $usuario->habilidades);

        $this->actingAs($usuario)->get('/voluntario/perfil')->assertSee('71234567')->assertSee('Amarilis');
    }

    public function test_el_perfil_valida_dni_y_telefono(): void
    {
        $this->actingAs($this->voluntario())->post('/voluntario/perfil', [
            'dni' => '123', 'telefono' => 'abc', 'distrito' => '', 'habilidades' => [], 'disponibilidad' => '',
        ])->assertSessionHasErrors(['dni', 'telefono', 'distrito', 'habilidades', 'disponibilidad']);
    }

    public function test_otros_roles_no_pueden_usar_el_modulo_del_voluntario(): void
    {
        $organizacion = User::factory()->create(['rol' => 'organizacion']);
        $convocatoria = Convocatoria::factory()->create();

        $this->actingAs($organizacion)->get('/voluntario/convocatorias')->assertForbidden();
        $this->actingAs($organizacion)->post("/voluntario/convocatorias/{$convocatoria->id}/postular", [])->assertForbidden();
    }
}
