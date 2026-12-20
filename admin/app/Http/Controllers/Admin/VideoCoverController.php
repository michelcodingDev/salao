<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoCoverController extends Controller
{
    /**
     * Recebe o frame (JPEG/PNG/WebP) capturado no navegador a partir do
     * vídeo enviado, grava no disco público e devolve o caminho para o
     * campo Capa. Não há ffmpeg no servidor, então o frame é gerado no
     * cliente (canvas) e postado aqui (T152).
     */
    public function store(Request $request): JsonResponse
    {
        abort_unless($this->hasRole(), 403, 'Você não tem permissão para gerar capas de vídeo.');

        $validated = $request->validate([
            'cover' => ['required', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120'],
            'previous_cover' => ['nullable', 'string', 'max:500'],
        ]);

        $disk = (string) config('tyro-dashboard.uploads.disk', 'public');
        $directory = (string) config('tyro-dashboard.uploads.directory', 'uploads');

        $this->deletePreviousCover((string) ($validated['previous_cover'] ?? ''), $disk);

        $path = $request->file('cover')->store($directory, $disk);

        return response()->json([
            'path' => $path,
            'url' => Storage::disk($disk)->url($path),
        ]);
    }

    /**
     * Apaga apenas capas auto-geradas anteriores (pasta uploads/). Capas
     * manuais (ex.: ./images/...) nunca são tocadas.
     */
    private function deletePreviousCover(string $previous, string $disk): void
    {
        if ($previous === '' || ! str_starts_with($previous, '/storage/')) {
            return;
        }

        $relative = ltrim(substr($previous, strlen('/storage/')), '/');

        if (! str_starts_with($relative, 'uploads/') || str_contains($relative, '..')) {
            return;
        }

        if (Storage::disk($disk)->exists($relative)) {
            Storage::disk($disk)->delete($relative);
        }
    }

    /**
     * Mesmas regras de acesso do recurso Vídeos (roles da config do Tyro).
     */
    private function hasRole(): bool
    {
        $user = auth()->user();

        if ($user === null || ! method_exists($user, 'tyroRoleSlugs')) {
            return false;
        }

        $allowed = config('tyro-dashboard.resources.videos.roles', []);

        if ($allowed === []) {
            $allowed = config('tyro-dashboard.admin_roles', ['admin', 'super-admin']);
        }

        return array_intersect($allowed, $user->tyroRoleSlugs()) !== [];
    }
}
