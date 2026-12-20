<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Video;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VideoCoverCaptureTest extends TestCase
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

    public function test_guest_is_unauthorized(): void
    {
        $this->postJson('/admin/videos/cover')->assertUnauthorized();
    }

    public function test_editor_can_save_a_captured_cover(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->userWithRole('editor', 'cover-editor@salao.com'))
            ->postJson('/admin/videos/cover', [
                'cover' => UploadedFile::fake()->image('capa.jpg', 640, 360),
            ]);

        $response->assertOk();

        $path = (string) $response->json('path');

        $this->assertStringStartsWith('uploads/', $path);
        Storage::disk('public')->assertExists($path);
        $this->assertSame('/storage/'.$path, $response->json('url'));
    }

    public function test_previous_auto_generated_cover_is_replaced(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('uploads/capa-antiga.jpg', 'conteúdo antigo');

        $this->actingAs($this->userWithRole('editor', 'cover-troca@salao.com'))
            ->postJson('/admin/videos/cover', [
                'cover' => UploadedFile::fake()->image('nova.jpg'),
                'previous_cover' => '/storage/uploads/capa-antiga.jpg',
            ])
            ->assertOk();

        Storage::disk('public')->assertMissing('uploads/capa-antiga.jpg');
    }

    public function test_manual_cover_values_are_never_deleted(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('images/manual.jpg', 'manter');

        $this->actingAs($this->userWithRole('editor', 'cover-manual@salao.com'))
            ->postJson('/admin/videos/cover', [
                'cover' => UploadedFile::fake()->image('nova.jpg'),
                'previous_cover' => './images/manual.jpg',
            ])
            ->assertOk();

        Storage::disk('public')->assertExists('images/manual.jpg');
    }

    public function test_non_image_files_are_rejected(): void
    {
        Storage::fake('public');

        $this->actingAs($this->userWithRole('editor', 'cover-invalido@salao.com'))
            ->postJson('/admin/videos/cover', [
                'cover' => UploadedFile::fake()->create('nota.txt', 4, 'text/plain'),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cover');
    }

    public function test_role_without_access_gets_403(): void
    {
        Storage::fake('public');

        $this->actingAs($this->userWithRole('cliente', 'cover-cliente@salao.com'))
            ->postJson('/admin/videos/cover', [
                'cover' => UploadedFile::fake()->image('x.jpg'),
            ])
            ->assertForbidden();
    }

    public function test_video_forms_wire_the_cover_capture(): void
    {
        $admin = $this->userWithRole('admin', 'cover-admin@salao.com');

        $this->actingAs($admin)
            ->get('/dashboard/resources/videos/create')
            ->assertOk()
            // @js() escapa as barras da URL no HTML servido.
            ->assertSee('admin\\/videos\\/cover', false)
            ->assertSee('handleVideoFile', false)
            ->assertSee('captureFrame', false)
            // Guarda de corrida: o submit é bloqueado até a capa terminar.
            ->assertSee('__videoCoverPending', false)
            ->assertSee('data-cover-status', false);

        $video = Video::create([
            'title' => 'Vídeo sem capa',
            'src' => 'uploads/sem-capa.mp4',
            'type' => 'self',
            'video_file' => 'uploads/sem-capa.mp4',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get('/dashboard/resources/videos/'.$video->id.'/edit')
            ->assertOk()
            // Botão para gerar capa do vídeo atual (caso do vídeo sem capa).
            ->assertSee('Gerar capa do vídeo atual', false);
    }
}
