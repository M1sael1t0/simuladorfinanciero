<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Actualización del perfil desde el modal del simulador (SimuladorUI::actualizarPerfil()).
 *
 * Cambiar solo el nombre no requiere contraseña; cambiar el correo o la contraseña
 * exige la contraseña actual (password_actual), igual que los formularios de Breeze.
 */
class ActualizarPerfilRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class, 'email')->ignore($this->user()->id),
            ],
            'password' => ['nullable', 'string', Password::defaults(), 'confirmed'],
            'password_actual' => [
                Rule::requiredIf(fn (): bool => $this->cambiaDatosSensibles()),
                'nullable',
                'string',
                'current_password',
            ],
        ];
    }

    /**
     * Indica si la petición cambia el correo o la contraseña de la cuenta.
     */
    public function cambiaDatosSensibles(): bool
    {
        $correo = $this->input('correo');

        return filled($this->input('password'))
            || (is_string($correo) && $correo !== $this->user()->email);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'max' => 'El campo :attribute no puede tener más de :max caracteres.',
            'lowercase' => 'El :attribute debe escribirse en minúsculas.',
            'email' => 'El :attribute no es una dirección válida.',
            'correo.unique' => 'Ese correo ya está registrado por otro usuario.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
            'password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
            'password_actual.required' => 'Escribe tu contraseña actual para cambiar el correo o la contraseña.',
            'password_actual.current_password' => 'La contraseña actual no es correcta.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'correo' => 'correo electrónico',
            'password' => 'contraseña',
            'password_actual' => 'contraseña actual',
        ];
    }
}
