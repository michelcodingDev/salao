<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

    public function test_whatsapp_number_accepts_international_format(): void
    {
        $editor = $this->userWithRole('editor', 'editor-whatsapp-format@salao.com');

        $this->actingAs($editor)
            ->put('/admin/site-settings', [
                'whatsapp_number' => '+55 16 99733-3500',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('+55 16 99733-3500', SiteSetting::where('key', 'whatsapp_number')->value('value'));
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

    public function test_page_shows_the_hero_video_dropzone(): void
    {
        $this->actingAs($this->userWithRole('editor', 'editor-dropzone@salao.com'))
            ->get('/admin/site-settings')
            ->assertOk()
            ->assertSee('name="hero_video_file"', false)
            ->assertSee('Arraste o vídeo ou clique para enviar')
            ->assertSee('Sem vídeo enviado');
    }

    public function test_pages_carry_the_button_loading_spinner(): void
    {
        // Regressão: todo botão "Salvando…" precisa do spinner (.btn.loading),
        // CSS publicado + classe aplicada pelo JS no submit.
        $this->actingAs($this->userWithRole('editor', 'editor-loading@salao.com'))
            ->get('/admin/site-settings')
            ->assertOk()
            ->assertSee('.btn.loading::after', false)
            ->assertSee("classList.add('loading')", false);
    }

    public function test_form_spofs_the_put_method_like_a_browser_does(): void
    {
        // Regressão do 405: sem o @method('PUT') o formulário envia POST puro
        // e a rota (GET/PUT) rejeita com MethodNotAllowedHttpException.
        $this->actingAs($this->userWithRole('editor', 'editor-spoof@salao.com'))
            ->get('/admin/site-settings')
            ->assertOk()
            ->assertSee('name="_method" value="PUT"', false);
    }

    public function test_browser_style_post_with_method_spoofing_saves(): void
    {
        $editor = $this->userWithRole('editor', 'editor-form@salao.com');

        $this->actingAs($editor)
            ->post('/admin/site-settings', [
                '_method' => 'PUT',
                'hero_title' => 'Título via formulário',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('Título via formulário', SiteSetting::where('key', 'hero_title')->value('value'));
    }

    public function test_editor_can_upload_the_hero_video(): void
    {
        Storage::fake('public');

        $this->actingAs($this->userWithRole('editor', 'editor-upload@salao.com'))
            ->put('/admin/site-settings', [
                'hero_title' => 'Título com vídeo',
                'hero_video_file' => UploadedFile::fake()->create('hero.mp4', 64, 'video/mp4'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $path = SiteSetting::where('key', 'hero_video')->value('value');

        $this->assertNotNull($path);
        $this->assertNotEmpty($path);
        Storage::disk('public')->assertExists($path);
        $this->assertStringContainsString('uploads/', (string) $path);
        $this->assertSame('Alterações salvas. Vídeo do hero atualizado.', session('success'));
    }

    public function test_current_video_shows_a_delete_button_instead_of_a_checkbox(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('uploads/atual.mp4', 'conteúdo');
        SiteSetting::create(['key' => 'hero_video', 'value' => 'uploads/atual.mp4']);

        $this->actingAs($this->userWithRole('editor', 'editor-botao@salao.com'))
            ->get('/admin/site-settings')
            ->assertOk()
            ->assertSee('Deletar vídeo')
            ->assertSee('name="hero_video_remove"', false)
            ->assertSee('btn-destructive')
            ->assertDontSee('Remover vídeo (o hero volta ao vídeo padrão)');
    }

    public function test_new_upload_replaces_the_previous_hero_video_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('uploads/antigo.mp4', 'conteúdo antigo');
        SiteSetting::create(['key' => 'hero_video', 'value' => 'uploads/antigo.mp4']);

        $this->actingAs($this->userWithRole('editor', 'editor-replace@salao.com'))
            ->put('/admin/site-settings', [
                'hero_video_file' => UploadedFile::fake()->create('novo.webm', 64, 'video/webm'),
            ])
            ->assertRedirect();

        $newPath = (string) SiteSetting::where('key', 'hero_video')->value('value');

        $this->assertNotSame('uploads/antigo.mp4', $newPath);
        Storage::disk('public')->assertMissing('uploads/antigo.mp4');
        Storage::disk('public')->assertExists($newPath);
    }

    public function test_delete_button_flow_removes_the_hero_video(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('uploads/atual.mp4', 'conteúdo');
        SiteSetting::create(['key' => 'hero_video', 'value' => 'uploads/atual.mp4']);

        $this->actingAs($this->userWithRole('editor', 'editor-remove@salao.com'))
            ->put('/admin/site-settings', ['hero_video_remove' => '1'])
            ->assertRedirect()
            ->assertSessionHas('success', 'Alterações salvas. Vídeo do hero removido.');

        $this->assertSame('', (string) SiteSetting::where('key', 'hero_video')->value('value'));
        Storage::disk('public')->assertMissing('uploads/atual.mp4');
    }

    public function test_partial_update_does_not_wipe_other_settings(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('uploads/atual.mp4', 'conteúdo');
        SiteSetting::create(['key' => 'hero_video', 'value' => 'uploads/atual.mp4']);
        SiteSetting::create(['key' => 'hero_title', 'value' => 'Título existente']);

        $this->actingAs($this->userWithRole('editor', 'editor-parcial@salao.com'))
            ->put('/admin/site-settings', ['hero_video_remove' => '1'])
            ->assertRedirect();

        $this->assertSame('Título existente', SiteSetting::where('key', 'hero_title')->value('value'));
        $this->assertSame('', (string) SiteSetting::where('key', 'hero_video')->value('value'));
        Storage::disk('public')->assertMissing('uploads/atual.mp4');
    }

    public function test_hero_video_rejects_non_video_files(): void
    {
        Storage::fake('public');

        $this->actingAs($this->userWithRole('editor', 'editor-invalido@salao.com'))
            ->put('/admin/site-settings', [
                'hero_video_file' => UploadedFile::fake()->create('notas.txt', 4, 'text/plain'),
            ])
            ->assertSessionHasErrors('hero_video_file');

        $this->assertNull(SiteSetting::where('key', 'hero_video')->first());
    }

    public function test_site_api_exposes_hero_settings_including_video(): void
    {
        SiteSetting::create(['key' => 'hero_title', 'value' => 'Título do banco']);
        SiteSetting::create(['key' => 'hero_lead', 'value' => 'Lead do banco']);
        SiteSetting::create(['key' => 'hero_video', 'value' => 'uploads/hero-banco.mp4']);

        $this->getJson('/api/v1/site')
            ->assertOk()
            ->assertJsonFragment(['key' => 'hero_title', 'value' => 'Título do banco'])
            ->assertJsonFragment(['key' => 'hero_lead', 'value' => 'Lead do banco'])
            ->assertJsonFragment(['key' => 'hero_video', 'value' => 'uploads/hero-banco.mp4']);
    }
}
