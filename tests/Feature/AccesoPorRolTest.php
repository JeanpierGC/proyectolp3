<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccesoPorRolTest extends TestCase
{
    use RefreshDatabase;

    private array $rutas = [
        'admin' => '/admin',
        'organizacion' => '/organizacion',
        'coordinador' => '/coordinador',
        'voluntario' => '/voluntario',
    ];

    public function test_un_invitado_es_redirigido_al_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/voluntario')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_cada_usuario_entra_a_su_panel_y_recibe_403_en_el_de_otros(): void
    {
        foreach ($this->rutas as $rol => $ruta) {
            $usuario = User::factory()->create(['rol' => $rol]);

            $this->actingAs($usuario)->get($ruta)->assertOk();

            foreach ($this->rutas as $otroRol => $otraRuta) {
                if ($otroRol !== $rol) {
                    $this->actingAs($usuario)->get($otraRuta)->assertForbidden();
                }
            }
        }
    }

    public function test_el_dashboard_redirige_al_panel_del_rol(): void
    {
        $usuario = User::factory()->create(['rol' => 'coordinador']);
        $this->actingAs($usuario)->get('/dashboard')->assertRedirect('/coordinador');
    }

    public function test_el_registro_crea_un_voluntario(): void
    {
        $this->post('/registro', [
            'name' => 'Ana Prueba', 'email' => 'ana@prueba.test',
            'password' => 'clave12345', 'password_confirmation' => 'clave12345', 'rol' => 'voluntario',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', ['email' => 'ana@prueba.test', 'rol' => 'voluntario']);
    }

    public function test_el_registro_no_deja_elegir_admin(): void
    {
        $this->post('/registro', [
            'name' => 'Malo', 'email' => 'malo@prueba.test',
            'password' => 'clave12345', 'password_confirmation' => 'clave12345', 'rol' => 'admin',
        ])->assertSessionHasErrors('rol');
    }

    public function test_el_login_funciona_con_el_usuario_de_prueba(): void
    {
        $this->seed();

        $this->post('/login', ['email' => 'voluntario@voluntared.test', 'password' => 'password'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_los_formularios_muestran_errores_de_validacion(): void
    {
        $usuario = User::factory()->create(['rol' => 'voluntario']);

        $this->actingAs($usuario)->post('/voluntario/perfil', [])
            ->assertSessionHasErrors(['dni', 'telefono', 'distrito', 'habilidades', 'disponibilidad']);
    }
}
