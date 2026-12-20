<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
     * Chave que guarda o caminho do vídeo do hero no storage público
     * (mesma pasta/regra de upload do recurso Vídeos, T139).
     */
    private const HERO_VIDEO_KEY = 'hero_video';

    /**
     * Página única de configurações do site (Hero + Contato).
     */
    public function index(): View
    {
        $this->authorizePage();

        $settings = SiteSetting::query()
            ->whereIn('key', [...self::EDITABLE_KEYS, self::HERO_VIDEO_KEY])
            ->pluck('value', 'key');

        $fields = [];

        foreach (self::EDITABLE_KEYS as $key) {
            $fields[$key] = (string) $settings->get($key, '');
        }

        $heroVideoPath = (string) $settings->get(self::HERO_VIDEO_KEY, '');
        $heroVideoUrl = null;

        if ($heroVideoPath !== '' && Storage::disk($this->uploadDisk())->exists($heroVideoPath)) {
            $heroVideoUrl = Storage::disk($this->uploadDisk())->url($heroVideoPath);
        }

        return view('admin.site-settings.index', [
            'fields' => $fields,
            'heroVideoPath' => $heroVideoUrl !== null ? $heroVideoPath : '',
            'heroVideoUrl' => $heroVideoUrl,
        ]);
    }

    /**
     * Salva as configurações (upsert key/value), o upload do vídeo do
     * hero e invalida o cache da API automaticamente via trait
     * InvalidatesApiCache do model.
     */
    public function update(Request $request): RedirectResponse
    {
        $this->authorizePage();

        $validated = $request->validate([
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_lead' => ['nullable', 'string', 'max:1000'],
            'whatsapp_number' => ['nullable', 'string', 'max:30', 'regex:/^\+?[\d\s\-\.\(\)]{7,}$/'],
            'whatsapp_message' => ['nullable', 'string', 'max:1000'],
            'email' => ['nullable', 'email:rfc', 'max:255'],
            'hero_video_file' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:102400'],
            'hero_video_remove' => ['nullable', 'boolean'],
        ]);

        // Só grava campos presentes no request: um envio parcial (ex.: só o
        // checkbox de remover o vídeo) não apaga os demais valores.
        foreach (self::EDITABLE_KEYS as $key) {
            if (! $request->has($key)) {
                continue;
            }

            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => (string) ($validated[$key] ?? '')],
            );
        }

        $videoNote = $this->handleHeroVideo($request);

        return back()->with('success', 'Alterações salvas.'.$videoNote);
    }

    /**
     * Vídeo do hero: um novo upload substitui o arquivo atual; o botão
     * "Deletar vídeo" apaga o arquivo e limpa a chave (o site volta ao
     * vídeo padrão). Sem nenhuma das duas ações, o vídeo atual é mantido.
     *
     * @return string nota para a mensagem de sucesso (vazia se não houve mudança)
     */
    private function handleHeroVideo(Request $request): string
    {
        $currentPath = (string) (SiteSetting::query()
            ->where('key', self::HERO_VIDEO_KEY)
            ->value('value') ?? '');

        $hasUpload = $request->hasFile('hero_video_file')
            && $request->file('hero_video_file')->isValid();

        if ($hasUpload) {
            $disk = $this->uploadDisk();

            if ($currentPath !== '') {
                Storage::disk($disk)->delete($currentPath);
            }

            $newPath = $request->file('hero_video_file')->store(
                $this->uploadDirectory(),
                $disk,
            );

            SiteSetting::query()->updateOrCreate(
                ['key' => self::HERO_VIDEO_KEY],
                ['value' => $newPath],
            );

            return ' Vídeo do hero atualizado.';
        }

        if ($request->boolean('hero_video_remove')) {
            if ($currentPath !== '') {
                Storage::disk($this->uploadDisk())->delete($currentPath);
            }

            SiteSetting::query()->updateOrCreate(
                ['key' => self::HERO_VIDEO_KEY],
                ['value' => ''],
            );

            return ' Vídeo do hero removido.';
        }

        return '';
    }

    private function uploadDisk(): string
    {
        return (string) config('tyro-dashboard.uploads.disk', 'public');
    }

    private function uploadDirectory(): string
    {
        return (string) config('tyro-dashboard.uploads.directory', 'uploads');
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
