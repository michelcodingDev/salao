<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingsController extends Controller
{
    /**
     * Chaves editáveis nesta página — mesmo contrato do recurso
     * `site_settings` do Tyro (key/value), sem CRUD de tabela.
     *
     * @var list<string>
     */
    private const EDITABLE_KEYS = [
        'hero_title',
        'hero_lead',
        'whatsapp_number',
        'whatsapp_message',
        'email',
    ];

    /**
     * Página única de configurações do site (Hero + Contato).
     */
    public function index(): View
    {
        $this->authorizePage();

        $settings = SiteSetting::query()
            ->whereIn('key', self::EDITABLE_KEYS)
            ->pluck('value', 'key');

        $fields = [];

        foreach (self::EDITABLE_KEYS as $key) {
            $fields[$key] = (string) $settings->get($key, '');
        }

        return view('admin.site-settings.index', [
            'fields' => $fields,
        ]);
    }

    /**
     * Salva as configurações (upsert key/value) e invalida o cache da API
     * automaticamente via trait InvalidatesApiCache do model.
     */
    public function update(Request $request): RedirectResponse
    {
        $this->authorizePage();

        $validated = $request->validate([
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_lead' => ['nullable', 'string', 'max:1000'],
            'whatsapp_number' => ['nullable', 'string', 'max:30', 'regex:/^\d+$/'],
            'whatsapp_message' => ['nullable', 'string', 'max:1000'],
            'email' => ['nullable', 'email:rfc', 'max:255'],
        ]);

        foreach (self::EDITABLE_KEYS as $key) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => (string) ($validated[$key] ?? '')],
            );
        }

        return back()->with('success', 'Alterações salvas.');
    }

    /**
     * Mesma regra de acesso do recurso `site_settings` do Tyro:
     * papéis definidos na config (admin/manager/editor) ou admins do painel.
     */
    private function authorizePage(): void
    {
        $user = auth()->user();

        abort_if($user === null || ! method_exists($user, 'tyroRoleSlugs'), 403);

        $allowed = config('tyro-dashboard.resources.site_settings.roles', []);

        if ($allowed === []) {
            $allowed = config('tyro-dashboard.admin_roles', ['admin', 'super-admin']);
        }

        $userRoles = $user->tyroRoleSlugs();

        abort_unless(
            array_intersect($allowed, $userRoles) !== [],
            403,
            'Você não tem permissão para acessar esta página.'
        );
    }
}
