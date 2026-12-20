<?php

namespace Tests\Feature;

use App\Models\GalleryPhoto;
use App\Models\Package;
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

        GalleryPhoto::create([
            'image' => 'images/momentos/inativa.webp',
            'label' => 'Foto inativa',
            'is_active' => false,
        ]);

        $response = $this->actingAs($this->editor)->get('/dashboard/resources/gallery_photos');

        $response->assertOk();
        $response->assertSee('resource-thumb');
        $response->assertSee('images/momentos/teste.webp');
        $response->assertSee('actions-dropdown-toggle');
        // Regressão da T153: os selos reais (markup), não strings soltas —
        // as anteriores casavam com comentários do CSS e passavam à toa.
        $response->assertSee('badge-success">Ativo<', false);
        $response->assertSee('badge-warning">Inativo<', false);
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

    public function test_editor_can_reorder_by_dragging_without_order_field(): void
    {
        $a = GalleryPhoto::create(['image' => 'images/momentos/a.webp', 'label' => 'Foto A', 'sort_order' => 1, 'is_active' => true]);
        $b = GalleryPhoto::create(['image' => 'images/momentos/b.webp', 'label' => 'Foto B', 'sort_order' => 2, 'is_active' => true]);
        $c = GalleryPhoto::create(['image' => 'images/momentos/c.webp', 'label' => 'Foto C', 'sort_order' => 3, 'is_active' => true]);

        $this->assertTrue(config('tyro-dashboard.resources.gallery_photos.fields.sort_order.hide_in_form'));

        $this->actingAs($this->editor)
            ->get('/dashboard/resources/gallery_photos/create')
            ->assertOk()
            ->assertDontSee('name="sort_order"', false)
            ->assertSee('Arraste a imagem ou clique para enviar');

        $this->actingAs($this->editor)
            ->postJson('/dashboard/resources/gallery_photos/reorder', ['ids' => [$c->id, $a->id, $b->id]])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('gallery_photos', ['id' => $c->id, 'sort_order' => 1]);
        $this->assertDatabaseHas('gallery_photos', ['id' => $a->id, 'sort_order' => 2]);
        $this->assertDatabaseHas('gallery_photos', ['id' => $b->id, 'sort_order' => 3]);

        $this->actingAs($this->editor)
            ->get('/dashboard/resources/gallery_photos')
            ->assertOk()
            ->assertSee('reorderRowEls.length', false)
            ->assertDontSee('reorderRowsCount', false);
    }

    public function test_reorder_rejects_unknown_resource(): void
    {
        $this->actingAs($this->editor)
            ->postJson('/dashboard/resources/inexistente/reorder', ['ids' => [1]])
            ->assertNotFound();
    }

    public function test_list_defaults_to_dragged_sort_order_and_site_api_reflects_it(): void
    {
        GalleryPhoto::create(['image' => 'images/momentos/b.webp', 'label' => 'Foto B', 'sort_order' => 1, 'is_active' => true]);
        GalleryPhoto::create(['image' => 'images/momentos/a.webp', 'label' => 'Foto A', 'sort_order' => 2, 'is_active' => true]);

        $this->actingAs($this->editor)
            ->get('/dashboard/resources/gallery_photos?sort_by=sort_order&sort_dir=asc')
            ->assertOk()
            ->assertSeeInOrder(['Foto B', 'Foto A']);

        $this->actingAs($this->editor)
            ->get('/dashboard/resources/gallery_photos')
            ->assertOk()
            ->assertSee("initialParams.set('sort_by', 'sort_order')", false);

        $this->getJson('/api/v1/site')
            ->assertOk()
            ->assertSeeInOrder(['Foto B', 'Foto A']);
    }

    public function test_package_features_are_ordered_by_sort_order(): void
    {
        $package = Package::create([
            'name' => 'Plano Ordenado',
            'slug' => 'plano-ordenado',
            'tagline' => 'Subtítulo',
            'prices' => ['30' => 1699],
            'is_active' => true,
        ]);
        $package->features()->create(['text' => 'Segundo', 'sort_order' => 2]);
        $package->features()->create(['text' => 'Primeiro', 'sort_order' => 1]);

        $this->assertSame(
            ['Primeiro', 'Segundo'],
            $package->fresh()->features->pluck('text')->all()
        );
    }
}
