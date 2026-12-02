<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * PUT /profile: actualización del perfil desde el modal del simulador.
 * La contraseña de las factories de usuario es "password".
 */
class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_update_their_profile(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->putJson(route('profile.update-json'), [
            'nombre' => 'Nombre Actualizado',
            'correo' => 'actualizado@example.com',
            'password' => 'NuevaClave2026!',
            'password_confirmation' => 'NuevaClave2026!',
            'password_actual' => 'password',
        ]);

        $response->assertOk()->assertExactJson(['success' => true]);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nombre Actualizado',
            'email' => 'actualizado@example.com',
        ]);
        $this->assertTrue(Hash::check('NuevaClave2026!', $user->fresh()->password));
    }

    public function test_guest_cannot_update_a_profile(): void
    {
        $response = $this->putJson(route('profile.update-json'), [
            'nombre' => 'Nombre no autorizado',
            'correo' => 'noautorizado@example.com',
        ]);

        $response->assertUnauthorized();
    }

    public function test_changing_only_the_name_does_not_require_the_current_password(): void
    {
        $user = User::factory()->create();
        $hashAnterior = $user->password;

        $this->actingAs($user)->putJson(route('profile.update-json'), [
            'nombre' => 'Solo Nombre',
            'correo' => $user->email,
            'password' => '',
            'password_actual' => '',
        ])->assertOk()->assertExactJson(['success' => true]);

        $user->refresh();
        $this->assertSame('Solo Nombre', $user->name);
        $this->assertSame($hashAnterior, $user->password);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_changing_the_email_requires_the_current_password(): void
    {
        $user = User::factory()->create(['email' => 'original@example.com']);

        $response = $this->actingAs($user)->putJson(route('profile.update-json'), [
            'nombre' => $user->name,
            'correo' => 'robado@example.com',
        ]);

        $response->assertUnprocessable()->assertJsonValidationErrors([
            'password_actual' => 'Escribe tu contraseña actual para cambiar el correo o la contraseña.',
        ]);
        $this->assertSame('original@example.com', $user->fresh()->email);
    }

    public function test_changing_the_password_requires_the_current_password(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->putJson(route('profile.update-json'), [
            'nombre' => $user->name,
            'correo' => $user->email,
            'password' => 'NuevaClave2026!',
            'password_confirmation' => 'NuevaClave2026!',
        ]);

        $response->assertUnprocessable()->assertJsonValidationErrors(['password_actual']);
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_wrong_current_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->putJson(route('profile.update-json'), [
            'nombre' => $user->name,
            'correo' => 'otro@example.com',
            'password_actual' => 'incorrecta',
        ]);

        $response->assertUnprocessable()->assertJsonValidationErrors([
            'password_actual' => 'La contraseña actual no es correcta.',
        ]);
        $this->assertNotSame('otro@example.com', $user->fresh()->email);
    }

    public function test_new_password_must_be_confirmed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->putJson(route('profile.update-json'), [
            'nombre' => $user->name,
            'correo' => $user->email,
            'password' => 'NuevaClave2026!',
            'password_confirmation' => 'OtraDistinta2026!',
            'password_actual' => 'password',
        ]);

        $response->assertUnprocessable()->assertJsonValidationErrors([
            'password' => 'La confirmación de la nueva contraseña no coincide.',
        ]);
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_changing_the_email_resets_its_verification(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->putJson(route('profile.update-json'), [
            'nombre' => $user->name,
            'correo' => 'nuevo@example.com',
            'password_actual' => 'password',
        ])->assertOk();

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_email_already_used_by_another_user_is_rejected(): void
    {
        User::factory()->create(['email' => 'ocupado@example.com']);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->putJson(route('profile.update-json'), [
            'nombre' => 'Otro',
            'correo' => 'ocupado@example.com',
            'password_actual' => 'password',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['correo' => 'Ese correo ya está registrado por otro usuario.']);
    }

    public function test_name_and_email_are_required_and_password_must_be_long_enough(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->putJson(route('profile.update-json'), [
            'nombre' => '',
            'correo' => 'no-es-correo',
            'password' => 'corta',
            'password_confirmation' => 'corta',
            'password_actual' => 'password',
        ]);

        $response->assertUnprocessable()->assertJsonValidationErrors(['nombre', 'correo', 'password']);
        $this->assertNotSame('', $user->fresh()->name);
    }

    public function test_attempts_are_rate_limited(): void
    {
        $user = User::factory()->create();
        $intento = [
            'nombre' => $user->name,
            'correo' => 'otro@example.com',
            'password_actual' => 'incorrecta',
        ];

        for ($i = 0; $i < 6; $i++) {
            $this->actingAs($user)->putJson(route('profile.update-json'), $intento)->assertUnprocessable();
        }

        $this->actingAs($user)->putJson(route('profile.update-json'), $intento)->assertTooManyRequests();
    }

    public function test_simulator_page_includes_the_profile_modal_only_for_authenticated_users(): void
    {
        $this->get(route('simulador.index'))
            ->assertDontSee('id="modalPerfil"', false)
            ->assertDontSee('abrirModalPerfil()', false);

        $user = User::factory()->create(['name' => 'Ana Pérez', 'email' => 'ana@example.com']);

        $this->actingAs($user)->get(route('simulador.index'))
            ->assertSee('id="modalPerfil"', false)
            ->assertSee('onclick="abrirModalPerfil()"', false)
            ->assertSee('id="perfilPasswordActual"', false)
            ->assertSee('value="ana@example.com"', false)
            ->assertSee(route('profile.update-json'), false);
    }
}
