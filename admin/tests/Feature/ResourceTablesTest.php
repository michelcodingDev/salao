<?php

namespace Tests\Feature;

use App\Models\GalleryPhoto;
use App\Models\User;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResourceTablesTest extends TestCase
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

    public function test_gallery_index_shows_thumbnail_and_actions_dropdown_without_technical_columns(): void
    {
        GalleryPhoto::create([
            'image' => 'images/momentos/teste.webp',
            'label' => 'Foto teste',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->editor)->get('/dashboard/resources/gallery_photos');

        $response->assertOk();
        $response->assertSee('resource-thumb');
        $response->assertSee('images/momentos/teste.webp');
        $response->assertSee('actions-dropdown-toggle');
        $response->assertDontSee('Posição X');
        $response->assertDontSee('Ordem');
        $response->assertDontSee('Acento');
    }

    public function test_native_sorting_orders_by_label_using_tyro_sort_params(): void
    {
        $this->assertTrue(config('tyro-dashboard.resources.gallery_photos.fields.label.sortable'));

        GalleryPhoto::create(['image' => 'images/momentos/b.webp', 'label' => 'Foto B', 'is_active' => true]);
        GalleryPhoto::create(['image' => 'images/momentos/a.webp', 'label' => 'Foto A', 'is_active' => true]);

        $this->actingAs($this->editor)
            ->get('/dashboard/resources/gallery_photos?sort_by=label&sort_dir=asc')
            ->assertOk()
            ->assertSeeInOrder(['Foto A', 'Foto B']);

        $this->actingAs($this->editor)
            ->get('/dashboard/resources/gallery_photos?sort_by=label&sort_dir=desc')
            ->assertOk()
            ->assertSeeInOrder(['Foto B', 'Foto A']);
    }

    public function test_site_settings_menu_is_below_videos_in_sidebar(): void
    {
        $this->actingAs($this->editor)
            ->get('/dashboard')
            ->assertOk()
            ->assertSeeInOrder(['Vídeos', 'Configurações do Site']);
    }
}
