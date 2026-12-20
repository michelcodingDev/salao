<?php

namespace Tests\Feature;

use App\Http\Resources\VideoResource;
use App\Models\User;
use App\Models\Video;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VideosUploadTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin']
        );

        $this->admin = User::factory()->create([
            'name' => 'Admin Salão',
            'email' => 'admin@salao.com',
        ]);

        $this->admin->assignRole($role);
    }

    public function test_youtube_url_video_still_works(): void
    {
        $this->actingAs($this->admin)
            ->post('/dashboard/resources/videos', [
                'title' => 'Vídeo do YouTube',
                'subtitle' => 'Teste',
                'src' => 'https://www.youtube.com/embed/abc123XYZ09',
                'type' => 'youtube',
                'cover' => './images/espaco/salao.webp',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $video = Video::where('title', 'Vídeo do YouTube')->firstOrFail();

        $this->assertSame('https://www.youtube.com/embed/abc123XYZ09', $video->src);
        $this->assertEmpty($video->video_file);

        $payload = (new VideoResource($video))->toArray(request());

        $this->assertSame('youtube', $payload['type']);
        $this->assertSame('https://www.youtube.com/embed/abc123XYZ09', $payload['src']);
    }

    public function test_uploaded_video_becomes_self_with_storage_url(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)
            ->post('/dashboard/resources/videos', [
                'title' => 'Festa na piscina',
                'subtitle' => 'Upload',
                'src' => '',
                'type' => 'self',
                'cover' => './images/espaco/piscina.webp',
                'sort_order' => 2,
                'is_active' => '1',
                'video_file' => UploadedFile::fake()->create('festa.mp4', 1024, 'video/mp4'),
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $video = Video::where('title', 'Festa na piscina')->firstOrFail();

        $this->assertNotEmpty($video->video_file);
        Storage::disk('public')->assertExists($video->video_file);

        $payload = (new VideoResource($video))->toArray(request());

        $this->assertSame('self', $payload['type']);
        $this->assertSame($video->video_file, $payload['video_file']);
        $this->assertStringContainsString('/storage/uploads/', $payload['src']);
    }

    public function test_saving_a_video_invalidates_the_site_aggregate_cache(): void
    {
        // T155: o payload agregado /api/v1/site (chave `api.site`) precisa
        // ser invalidado quando um vídeo é salvo/excluído — sem isso, o
        // vídeo novo só apareceria no site após o TTL de 1h.
        Cache::put('api.site', ['videos' => []]);

        $video = Video::create([
            'title' => 'Vídeo do cache',
            'src' => 'https://www.youtube.com/embed/abc123XYZ09',
            'type' => 'youtube',
            'is_active' => true,
        ]);

        $this->assertFalse(Cache::has('api.site'), 'save should invalidate api.site');

        $video->delete();

        $this->assertFalse(Cache::has('api.site'), 'delete should invalidate api.site');
    }

    public function test_video_create_form_shows_upload_dropzone(): void
    {
        $this->actingAs($this->admin)
            ->get('/dashboard/resources/videos/create')
            ->assertOk()
            ->assertSee('Arraste o vídeo ou clique para enviar')
            ->assertSee('accept="video/mp4,video/webm"', false)
            ->assertSee('data-upload-dropzone', false)
            ->assertSee("input.id === 'video_file'", false)
            ->assertSee("typeSelect.value = 'self'", false)
            ->assertSee('id="resource-form"', false)
            ->assertSee('Salvando...', false)
            ->assertSee('fetch(resourceForm.action', false);
    }
}
