<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\User;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UpdatePackageTest extends TestCase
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

    public function test_editor_can_update_a_package(): void
    {
        $package = Package::create([
            'name' => 'Plano Antigo',
            'slug' => 'plano-antigo',
            'tagline' => 'Subtítulo antigo',
            'prices' => ['30' => 1699],
            'is_active' => true,
        ]);

        $this->actingAs($this->editor)
            ->put("/dashboard/resources/packages/{$package->id}", [
                'name' => 'Plano Atualizado',
                'slug' => 'plano-atualizado',
                'tagline' => 'Subtítulo atualizado',
                'accent' => 'var(--green)',
                'bg' => '',
                'prices' => ['30' => 1699],
                'is_active' => '1',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('packages', [
            'id' => $package->id,
            'name' => 'Plano Atualizado',
        ]);
    }
}