<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthErrorMessagesPtBrTest extends TestCase
{
    public function test_auth_failed_message_is_in_pt_br(): void
    {
        $this->assertSame(
            'Essas credenciais não correspondem aos nossos registros.',
            __('auth.failed', [], 'pt_BR')
        );
    }

    public function test_auth_throttle_keeps_seconds_placeholder(): void
    {
        $this->assertStringContainsString(':seconds', __('auth.throttle', [], 'pt_BR'));
    }

    public function test_password_broker_messages_are_translated(): void
    {
        $this->assertSame(
            'Este token de redefinição de senha é inválido.',
            __('passwords.token', [], 'pt_BR')
        );
        $this->assertSame(
            'Não encontramos um usuário com esse endereço de e-mail.',
            __('passwords.user', [], 'pt_BR')
        );
    }

    public function test_validation_messages_are_translated(): void
    {
        $this->assertSame(
            'O campo e-mail é obrigatório.',
            __('validation.required', ['attribute' => 'e-mail'], 'pt_BR')
        );
        $this->assertSame(
            'O campo e-mail deve ser um endereço de e-mail válido.',
            __('validation.email', ['attribute' => 'e-mail'], 'pt_BR')
        );
        $this->assertSame(
            'A senha está incorreta.',
            __('validation.current_password', [], 'pt_BR')
        );
    }

    public function test_pt_br_files_have_same_keys_as_english(): void
    {
        foreach (['auth', 'passwords', 'validation'] as $file) {
            $english = require base_path("vendor/laravel/framework/src/Illuminate/Translation/lang/en/{$file}.php");
            $portuguese = require lang_path("pt_BR/{$file}.php");

            $this->assertSame(
                $this->flattenKeys($english),
                $this->flattenKeys($portuguese),
                "As chaves pt_BR de {$file} divergem do inglês"
            );
        }
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<int, string>
     */
    private function flattenKeys(array $values, string $prefix = ''): array
    {
        $keys = [];

        foreach ($values as $key => $value) {
            if ($key === 'attributes') {
                continue;
            }

            $path = $prefix === '' ? (string) $key : "{$prefix}.{$key}";

            if (is_array($value)) {
                $keys = [...$keys, ...$this->flattenKeys($value, $path)];
            } else {
                $keys[] = $path;
            }
        }

        sort($keys);

        return $keys;
    }
}
