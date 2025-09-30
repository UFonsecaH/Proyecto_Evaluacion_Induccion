<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidEmail implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Check if email is properly formatted
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $fail('El correo electrónico debe tener un formato válido (ej: usuario@dominio.com)');
            return;
        }

        // Check if email has proper structure
        if (!str_contains($value, '@') || !str_contains($value, '.')) {
            $fail('El correo electrónico debe contener @ y un dominio válido');
            return;
        }

        // Check if email doesn't end with @
        if (str_ends_with($value, '@')) {
            $fail('El correo electrónico no puede terminar con @');
            return;
        }

        // Check if email has content before @
        $parts = explode('@', $value);
        if (empty($parts[0]) || strlen($parts[0]) < 2) {
            $fail('El correo electrónico debe tener un nombre de usuario válido');
            return;
        }
    }
}
