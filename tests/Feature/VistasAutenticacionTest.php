<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Vistas de login y registro con la identidad visual del simulador.
 */
class VistasAutenticacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_uses_the_simulator_identity_in_spanish(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('<title>Iniciar sesión — Simulador Financiero InnovaTecNM</title>', false)
            ->assertSee('Simulador Financiero InnovaTecNM')
            ->assertSee('img/logo_tecnm.png', false)
            ->assertSee('Correo electrónico')
            ->assertSee('Mantener la sesión iniciada')
            ->assertSee('Entrar al simulador')
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('href="'.route('password.request').'"', false)
            ->assertSee('href="'.route('simulador.index').'"', false);
    }

    public function test_login_form_keeps_the_fields_expected_by_breeze(): void
    {
        $this->get(route('login'))
            ->assertSee('action="'.route('login').'"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="remember"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_register_page_uses_the_simulator_identity_in_spanish(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk()
            ->assertSee('<title>Crear cuenta — Simulador Financiero InnovaTecNM</title>', false)
            ->assertSee('Nombre completo')
            ->assertSee('Confirmar contraseña')
            ->assertSee('Mínimo 8 caracteres.')
            ->assertSee('Crear cuenta y comenzar')
            ->assertSee('href="'.route('login').'"', false);
    }

    public function test_register_form_keeps_the_fields_expected_by_breeze(): void
    {
        $this->get(route('register'))
            ->assertSee('action="'.route('register').'"', false)
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_failed_login_shows_the_error_and_keeps_the_email(): void
    {
        User::factory()->create(['email' => 'ana@example.com']);

        $response = $this->from(route('login'))->followingRedirects()->post(route('login'), [
            'email' => 'ana@example.com',
            'password' => 'incorrecta',
        ]);

        $response->assertOk()
            ->assertSee('role="alert"', false)
            ->assertSee('El correo o la contraseña no son correctos.')
            ->assertSee('value="ana@example.com"', false)
            ->assertSee('border-rose-300', false);
    }

    public function test_register_validation_errors_are_shown_next_to_each_field(): void
    {
        $response = $this->from(route('register'))->followingRedirects()->post(route('register'), [
            'name' => 'Ana',
            'email' => 'no-es-correo',
            'password' => 'corta',
            'password_confirmation' => 'otra',
        ]);

        $response->assertOk()
            ->assertSee('value="Ana"', false)
            ->assertSee('value="no-es-correo"', false)
            ->assertSee('role="alert"', false)
            ->assertSee('El campo correo electrónico debe ser una dirección de correo válida.')
            ->assertSee('La confirmación de contraseña no coincide.')
            ->assertSee('El campo contraseña debe tener al menos 8 caracteres.');
    }

    public function test_email_already_registered_shows_a_spanish_message(): void
    {
        User::factory()->create(['email' => 'ocupado@example.com']);

        $response = $this->from(route('register'))->followingRedirects()->post(route('register'), [
            'name' => 'Ana',
            'email' => 'ocupado@example.com',
            'password' => 'ClaveSegura2026!',
            'password_confirmation' => 'ClaveSegura2026!',
        ]);

        $response->assertOk()->assertSee('El correo electrónico ya está registrado.');
    }

    public function test_login_throttle_message_is_in_spanish(): void
    {
        User::factory()->create(['email' => 'ana@example.com']);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), ['email' => 'ana@example.com', 'password' => 'incorrecta']);
        }

        $response = $this->from(route('login'))->followingRedirects()->post(route('login'), [
            'email' => 'ana@example.com',
            'password' => 'incorrecta',
        ]);

        $response->assertOk()->assertSee('Demasiados intentos de inicio de sesión. Inténtalo de nuevo en');
    }

    public function test_breeze_screens_and_emails_are_translated(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('¿Olvidaste tu contraseña? No hay problema.')
            ->assertSee('Enviar enlace para restablecer la contraseña');

        $this->assertSame('Restablece tu contraseña', __('Reset your password'));
        $this->assertSame('Verifica tu correo electrónico', __('Verify your email address'));
        $this->assertSame('Te enviamos por correo el enlace para restablecer tu contraseña.', __('passwords.sent'));
    }
}
