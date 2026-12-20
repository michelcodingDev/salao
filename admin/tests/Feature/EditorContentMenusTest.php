<?php

namespace Tests\Feature;

use App\Models\User;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorContentMenusTest extends TestCase
{
    use RefreshDatabase;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::firstOrCreate(
            ['slug' => 'editor'],
            ['name' => 'Editor']
        );

        $this->editor = User::factory()->create([
            'name' => 'Editor de Conteúdo',
            'email' => 'editor@salao.com',
        ]);

        $this->editor->assignRole($role);
    }

    public function test_editor_sees_only_content_resource_menus(): void
    {
        $response = $this->actingAs($this->editor)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('/images/logo-vila-renata.webp');
        $response->assertSee('Recursos');

        foreach (['Atrações', 'Cardápio', 'Galeria', 'Planos', 'Depoimentos', 'FAQs', 'Configurações do Site', 'Vídeos'] as $title) {
            $response->assertSee($title);
        }

        $response->assertDontSee('Biblioteca de Mídia');
        $response->assertDontSee('Meu Perfil');
        $response->assertDontSee('Link de Convite');
    }

    public function test_editor_role_is_allowed_on_all_content_resources(): void
    {
        $this->assertTrue($this->editor->isEditor());
        $this->assertFalse($this->editor->isAdmin());

        foreach (config('tyro-dashboard.resources') as $key => $resource) {
            $this->assertContains(
                'editor',
                $resource['roles'] ?? [],
                "Recurso {$key} deveria permitir o papel editor"
            );
        }
    }
}
