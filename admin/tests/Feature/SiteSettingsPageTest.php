<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsPageTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $roleSlug, string $email): User
    {
        $role = Role::firstOrCreate(
            ['slug' => $roleSlug],
            ['name' => ucfirst($roleSlug)]
        );

        $user = User::factory()->create([
            'name' => 'Usuário '.$roleSlug,
            'email' => $email,
        ]);

        $user->assignRole($role);

        return $user;
    }

    public function test_guest_is_redirected_from_the_page(): void
    {
        $this->get('/admin/site-settings')->assertRedirect();
    }

    public function test_editor_sees_a_single_form_page_with_all_fields(): void
    {
        SiteSetting::create(['key' => 'hero_title', 'value' => 'A festa perfeita tem pacote.']);
        SiteSetting::create(['key' => 'hero_lead', 'value' => 'Salão com jogos de mesas.']);

        $this->actingAs($this->userWithRole('editor', 'editor-page@salao.com'))
            ->get('/admin/site-settings')
            ->assertOk()
            ->assertSee('name="hero_title"', false)
            ->assertSee('name="hero_lead"', false)
            ->assertSee('name="whatsapp_number"', false)
            ->assertSee('name="whatsapp_message"', false)
            ->assertSee('name="email"', false)
            ->assertSee('A festa perfeita tem pacote.')
            ->assertSee('Salvar alterações')
            ->assertDontSee('<table', false);
    }

    public function test_editor_can_save_all_settings(): void
    {
        $editor = $this->userWithRole('editor', 'editor-save@salao.com');

        $this->actingAs($editor)
            ->put('/admin/site-settings', [
                'hero_title' => 'Novo título',
                'hero_lead' => 'Nova lead',
                'whatsapp_number' => '5511988887777',
                'whatsapp_message' => 'Olá!',
                'email' => 'contato@salao.local',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('Novo título', SiteSetting::where('key', 'hero_title')->value('value'));
        $this->assertSame('Nova lead', SiteSetting::where('key', 'hero_lead')->value('value'));
        $this->assertSame('5511988887777', SiteSetting::where('key', 'whatsapp_number')->value('value'));
        $this->assertSame('contato@salao.local', SiteSetting::where('key', 'email')->value('value'));
    }

    public function test_whatsapp_number_rejects_non_numeric_values(): void
    {
        $this->actingAs($this->userWithRole('editor', 'editor-whats@salao.com'))
            ->put('/admin/site-settings', ['whatsapp_number' => 'abc-123'])
            ->assertSessionHasErrors('whatsapp_number');
    }

    public function test_role_without_access_gets_403(): void
    {
        $user = $this->userWithRole('cliente', 'cliente-page@salao.com');

        $this->actingAs($user)->get('/admin/site-settings')->assertForbidden();
    }

    public function test_admin_role_also_has_access(): void
    {
        $this->actingAs($this->userWithRole('admin', 'admin-page@salao.com'))
            ->get('/admin/site-settings')
            ->assertOk();
    }

    public function test_legacy_resource_url_redirects_to_the_new_page(): void
    {
        $this->actingAs($this->userWithRole('editor', 'editor-legacy@salao.com'))
            ->get('/dashboard/resources/site_settings')
            ->assertRedirect('/admin/site-settings');
    }
}
