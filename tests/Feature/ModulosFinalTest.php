<?php

namespace Tests\Feature;

use App\Models\Convocatoria;
use App\Models\Notificacion;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ModulosFinalTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(string $rol, array $extra = []): User
    {
        return User::factory()->create(['rol' => $rol] + $extra);
    }

    private function postulacion(Convocatoria $c, ?User $v = null, string $estado = 'pendiente', array $extra = []): Postulacion
    {
        return Postulacion::create($extra + [
            'convocatoria_id' => $c->id, 'user_id' => ($v ?? $this->usuario('voluntario'))->id,
            'motivo' => 'Quiero ayudar en la actividad.', 'disponibilidad' => 'Tardes', 'estado' => $estado,
        ]);
    }

    // ---------- Notificaciones ----------

    public function test_aprobar_una_postulacion_avisa_al_voluntario(): void
    {
        $coord = $this->usuario('coordinador');
        $c = Convocatoria::factory()->create(['coordinador_id' => $coord->id]);
        $voluntario = $this->usuario('voluntario');
        $p = $this->postulacion($c, $voluntario);

        $this->actingAs($coord)->patch("/coordinador/postulaciones/{$p->id}", ['decision' => 'aprobada']);

        $this->assertDatabaseHas('notificaciones', ['user_id' => $voluntario->id, 'leida' => false]);
        $this->actingAs($voluntario)->get('/avisos')->assertOk()->assertSee('fue aprobada');
    }

    public function test_el_usuario_marca_sus_avisos_como_leidos_sin_tocar_los_ajenos(): void
    {
        $yo = $this->usuario('voluntario');
        $otro = $this->usuario('voluntario');
        Notificacion::avisar($yo, 'Aviso mío');
        Notificacion::avisar($otro, 'Aviso ajeno');

        $this->actingAs($yo)->post('/avisos/leer')->assertSessionHas('ok');

        $this->assertSame(0, $yo->avisosSinLeer());
        $this->assertSame(1, $otro->avisosSinLeer());
    }

    public function test_validar_una_organizacion_avisa_a_la_organizacion(): void
    {
        $org = $this->usuario('organizacion', ['estado_validacion' => 'pendiente']);

        $this->actingAs($this->usuario('admin'))->patch("/admin/organizaciones/{$org->id}", ['decision' => 'validada']);

        $this->assertDatabaseHas('notificaciones', ['user_id' => $org->id]);
    }

    // ---------- Coordinadores de la organización ----------

    public function test_la_organizacion_registra_un_coordinador_con_contrasena_cifrada(): void
    {
        $org = $this->usuario('organizacion');

        $this->actingAs($org)->post('/organizacion/coordinadores', [
            'name' => 'Marta Coordinadora', 'email' => 'marta@voluntared.test',
            'password' => 'clave-segura-1', 'password_confirmation' => 'clave-segura-1',
        ])->assertSessionHas('ok');

        $marta = User::where('email', 'marta@voluntared.test')->first();
        $this->assertSame('coordinador', $marta->rol);
        $this->assertSame($org->id, $marta->organizacion_id);
        $this->assertNotSame('clave-segura-1', $marta->password);
        $this->assertTrue(Hash::check('clave-segura-1', $marta->password));
    }

    public function test_registrar_coordinador_valida_correo_repetido_y_contrasena_corta(): void
    {
        $org = $this->usuario('organizacion');
        $existente = $this->usuario('voluntario');

        $this->actingAs($org)->post('/organizacion/coordinadores', [
            'name' => '', 'email' => $existente->email, 'password' => 'corta', 'password_confirmation' => 'otra',
        ])->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_solo_se_asigna_un_coordinador_propio_a_una_convocatoria_propia(): void
    {
        $org = $this->usuario('organizacion');
        $propio = $this->usuario('coordinador', ['organizacion_id' => $org->id]);
        $ajeno = $this->usuario('coordinador', ['organizacion_id' => $this->usuario('organizacion')->id]);
        $c = Convocatoria::factory()->create(['organizacion_id' => $org->id]);
        $otraOrg = Convocatoria::factory()->create();

        $this->actingAs($org)->patch("/organizacion/coordinadores/asignar/{$c->id}", ['coordinador_id' => $ajeno->id])
            ->assertSessionHasErrors('coordinador_id');
        $this->assertNull($c->fresh()->coordinador_id);

        $this->actingAs($org)->patch("/organizacion/coordinadores/asignar/{$c->id}", ['coordinador_id' => $propio->id])->assertSessionHas('ok');
        $this->assertSame($propio->id, $c->fresh()->coordinador_id);

        $this->actingAs($org)->patch("/organizacion/coordinadores/asignar/{$otraOrg->id}", ['coordinador_id' => $propio->id])->assertForbidden();
    }

    public function test_un_coordinador_solo_ve_y_evalua_sus_convocatorias(): void
    {
        $coord = $this->usuario('coordinador');
        $mia = Convocatoria::factory()->create(['coordinador_id' => $coord->id, 'titulo' => 'Actividad mía']);
        $ajena = Convocatoria::factory()->create(['titulo' => 'Actividad ajena']);
        $this->postulacion($mia);
        $pAjena = $this->postulacion($ajena);

        $this->actingAs($coord)->get('/coordinador/postulaciones')->assertSee('Actividad mía')->assertDontSee('Actividad ajena');
        $this->actingAs($coord)->patch("/coordinador/postulaciones/{$pAjena->id}", ['decision' => 'aprobada'])->assertForbidden();
        $this->actingAs($coord)->get("/coordinador/asistencia/{$ajena->id}")->assertForbidden();
        $this->assertSame('pendiente', $pAjena->fresh()->estado);
    }

    // ---------- Reportes ----------

    public function test_el_reporte_del_administrador_cuenta_postulantes_asistentes_y_horas(): void
    {
        $c = Convocatoria::factory()->create(['titulo' => 'Siembra de prueba']);
        $this->postulacion($c, null, 'aprobada', ['asistio' => true, 'horas' => 5]);
        $this->postulacion($c, null, 'pendiente');

        $fila = Convocatoria::reporte()->firstWhere('id', $c->id);
        $this->assertSame(2, $fila->postulantes);
        $this->assertSame(1, $fila->asistentes);
        $this->assertSame(5, (int) $fila->horas);

        $this->actingAs($this->usuario('admin'))->get('/admin/reportes')->assertOk()->assertSee('Siembra de prueba');
    }

    public function test_el_reporte_de_la_organizacion_solo_muestra_sus_actividades(): void
    {
        $org = $this->usuario('organizacion');
        Convocatoria::factory()->create(['organizacion_id' => $org->id, 'titulo' => 'Actividad propia']);
        Convocatoria::factory()->create(['titulo' => 'Actividad de otra organización']);

        $this->actingAs($org)->get('/organizacion/reportes')->assertSee('Actividad propia')->assertDontSee('Actividad de otra organización');
    }

    public function test_el_reporte_se_descarga_como_csv_y_solo_el_admin_entra_al_general(): void
    {
        Convocatoria::factory()->create(['titulo' => 'Para el CSV']);

        $respuesta = $this->actingAs($this->usuario('admin'))->get('/admin/reportes/exportar');
        $respuesta->assertOk()->assertDownload('reporte-general.csv');
        $this->assertStringContainsString('Para el CSV', $respuesta->streamedContent());

        $this->actingAs($this->usuario('organizacion'))->get('/admin/reportes')->assertForbidden();
    }

    // ---------- Recuperación de contraseña ----------

    public function test_se_envia_el_enlace_de_recuperacion_y_se_cambia_la_contrasena(): void
    {
        Notification::fake();
        $usuario = $this->usuario('voluntario');

        $this->post('/olvide', ['email' => $usuario->email])->assertSessionHas('ok');
        Notification::assertSentTo($usuario, ResetPassword::class, function ($n) use ($usuario) {
            $this->post('/restablecer', [
                'token' => $n->token, 'email' => $usuario->email,
                'password' => 'nueva-clave-123', 'password_confirmation' => 'nueva-clave-123',
            ])->assertRedirect('/login');

            return true;
        });

        $this->assertTrue(Hash::check('nueva-clave-123', $usuario->fresh()->password));
    }

    public function test_recuperar_con_correo_inexistente_responde_igual_y_el_token_falso_se_rechaza(): void
    {
        Notification::fake();

        $this->post('/olvide', ['email' => 'nadie@voluntared.test'])->assertSessionHas('ok');
        Notification::assertNothingSent();

        $usuario = $this->usuario('voluntario');
        $this->post('/restablecer', [
            'token' => 'token-falso', 'email' => $usuario->email,
            'password' => 'nueva-clave-123', 'password_confirmation' => 'nueva-clave-123',
        ])->assertSessionHasErrors('email');
        $this->assertFalse(Hash::check('nueva-clave-123', $usuario->fresh()->password));
    }

    // ---------- Perfil de la organización ----------

    public function test_la_organizacion_guarda_su_perfil_y_valida_el_telefono(): void
    {
        $org = $this->usuario('organizacion', ['ruc' => '20601234567']);

        $this->actingAs($org)->post('/organizacion/perfil', ['name' => $org->name, 'telefono' => '12345'])->assertSessionHasErrors('telefono');

        $this->actingAs($org)->post('/organizacion/perfil', [
            'name' => 'ONG Renovada', 'telefono' => '987654321', 'distrito' => 'Amarilis', 'descripcion' => 'Cuidamos el río.', 'ruc' => '99999999999',
        ])->assertSessionHas('ok');

        $org->refresh();
        $this->assertSame('ONG Renovada', $org->name);
        $this->assertSame('Cuidamos el río.', $org->descripcion);
        $this->assertSame('20601234567', $org->ruc);
    }

    // ---------- Constancias: PDF y verificación pública ----------

    public function test_la_asistencia_genera_un_codigo_de_constancia_y_avisa(): void
    {
        $coord = $this->usuario('coordinador');
        $c = Convocatoria::factory()->create(['fecha' => now()->toDateString(), 'coordinador_id' => $coord->id]);
        $p = $this->postulacion($c, null, 'aprobada');

        $this->actingAs($coord)->post("/coordinador/asistencia/{$c->id}", ['asistio' => [$p->id => 1], 'horas' => [$p->id => 3]]);

        $this->assertSame(10, strlen($p->fresh()->codigo_constancia));
        $this->assertDatabaseHas('notificaciones', ['user_id' => $p->user_id]);
    }

    public function test_la_constancia_se_descarga_en_pdf_solo_su_dueno(): void
    {
        $dueno = $this->usuario('voluntario');
        $c = Convocatoria::factory()->create(['estado' => 'finalizada']);
        $p = $this->postulacion($c, $dueno, 'aprobada', ['asistio' => true, 'horas' => 4, 'codigo_constancia' => 'ABCDE12345']);

        $respuesta = $this->actingAs($dueno)->get("/voluntario/constancias/{$p->id}/pdf");
        $respuesta->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $respuesta->getContent());
        $this->assertStringContainsString('ABCDE12345', $respuesta->getContent());

        $this->actingAs($this->usuario('voluntario'))->get("/voluntario/constancias/{$p->id}/pdf")->assertForbidden();
    }

    public function test_cualquiera_verifica_una_constancia_con_su_codigo(): void
    {
        $voluntario = $this->usuario('voluntario', ['name' => 'Lucía Verificada']);
        $c = Convocatoria::factory()->create(['estado' => 'finalizada']);
        $this->postulacion($c, $voluntario, 'aprobada', ['asistio' => true, 'horas' => 4, 'codigo_constancia' => 'ABCDE12345']);

        $this->get('/verificar?codigo=abcde12345')->assertOk()->assertSee('Constancia auténtica')->assertSee('Lucía Verificada');
        $this->get('/verificar?codigo=NOEXISTE01')->assertOk()->assertSee('No existe una constancia');
    }
}
