<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\User;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

    public function test_editing_package_with_json_string_prices_stores_valid_json(): void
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
                'name' => 'Plano Antigo',
                'slug' => 'plano-antigo',
                'tagline' => 'Subtítulo antigo',
                'accent' => 'var(--green)',
                'bg' => '',
                'prices' => '{"30": 1699, "40": 1899}',
                'is_active' => '1',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $raw = DB::table('packages')->where('id', $package->id)->value('prices');

        $this->assertSame(['30' => 1699, '40' => 1899], json_decode($raw, true));
    }

    public function test_legacy_double_encoded_prices_are_normalized_when_read(): void
    {
        $package = Package::create([
            'name' => 'Plano Antigo',
            'slug' => 'plano-antigo',
            'tagline' => 'Subtítulo antigo',
            'prices' => ['30' => 1699],
            'is_active' => true,
        ]);

        DB::table('packages')->where('id', $package->id)->update([
            'prices' => json_encode(json_encode(['30' => 1699])),
        ]);

        $package->refresh();

        $this->assertSame(['30' => 1699], $package->pricesArray());
        $this->assertSame('{"30":1699}', $package->prices);
    }
}
