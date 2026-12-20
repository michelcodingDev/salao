<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\User;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackagesFeaturesTest extends TestCase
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

    public function test_plans_index_shows_only_title_subtitle_and_active_columns(): void
    {
        Package::create([
            'name' => 'Plano Teste',
            'slug' => 'plano-teste',
            'tagline' => 'Subtítulo teste',
            'featured' => true,
            'prices' => ['30' => 1699],
            'is_active' => true,
        ]);

        $this->actingAs($this->editor)
            ->get('/dashboard/resources/packages')
            ->assertOk()
            ->assertSeeInOrder(['Título', 'Subtítulo', 'Ativo'])
            ->assertDontSee('Destaque')
            ->assertDontSee('Slug')
            ->assertDontSee('Ordem');
    }

    public function test_editor_can_add_plan_features_with_repeater_field(): void
    {
        $this->actingAs($this->editor)
            ->post('/dashboard/resources/packages', [
                'name' => 'Plano com Piscina',
                'slug' => 'plano-com-piscina',
                'tagline' => 'Diversão garantida',
                'accent' => 'var(--green)',
                'bg' => '',
                'prices' => ['30' => 1699],
                'is_active' => '1',
                'features' => ['Piscina de bolinha', 'Cama elástica', ''],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $package = Package::where('slug', 'plano-com-piscina')->firstOrFail();

        $this->assertSame(
            ['Piscina de bolinha', 'Cama elástica'],
            $package->features()->orderBy('sort_order')->pluck('text')->all()
        );
    }

    public function test_editing_plan_replaces_its_features(): void
    {
        $package = Package::create([
            'name' => 'Plano Antigo',
            'slug' => 'plano-antigo',
            'tagline' => 'Subtítulo antigo',
            'prices' => ['30' => 1699],
            'is_active' => true,
        ]);
        $package->features()->create(['text' => 'Item antigo', 'sort_order' => 1]);

        $this->actingAs($this->editor)
            ->put('/dashboard/resources/packages/'.$package->id, [
                'name' => 'Plano Antigo',
                'slug' => 'plano-antigo',
                'tagline' => 'Subtítulo antigo',
                'accent' => '',
                'bg' => '',
                'prices' => ['30' => 1699],
                'is_active' => '1',
                'features' => ['Somente novo item'],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(
            ['Somente novo item'],
            $package->fresh()->features()->pluck('text')->all()
        );
    }

    public function test_plan_create_form_shows_features_repeater(): void
    {
        $this->actingAs($this->editor)
            ->get('/dashboard/resources/packages/create')
            ->assertOk()
            ->assertSee('O que terá no plano')
            ->assertSee('Ex.: Piscina de bolinha')
            ->assertSee('+ Adicionar item')
            ->assertSee('data-feature-add', false)
            ->assertDontSee('name="sort_order"', false)
            ->assertSee('id="resource-form"', false);
    }
}
