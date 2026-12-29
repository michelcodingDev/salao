<?php

namespace App\Models;

use App\Models\Traits\InvalidatesApiCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class GalleryPhoto extends Model
{
    use InvalidatesApiCache;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'image',
        'label',
        'position_x',
        'position_y',
        'depth_z',
        'rotation',
        'width',
        'mobile_x',
        'mobile_y',
        'color',
        'sort_order',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'position_x' => 'float',
        'position_y' => 'float',
        'depth_z' => 'float',
        'rotation' => 'float',
        'width' => 'float',
        'mobile_x' => 'float',
        'mobile_y' => 'float',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function ($photo) {
            // Auto-preenche posições quando não informadas, distribuindo
            // em grade de 4 colunas para não sobrepor as fotos.
            $total = self::count();
            $coluna = $total % 4;
            $linha = (int) ($total / 4);

            $photo->position_x = $photo->position_x ?? match ($coluna) {
                0 => 5,
                1 => 45,
                2 => 75,
                default => 92,
            };
            $photo->position_y = $photo->position_y ?? match ($linha % 3) {
                0 => 10,
                1 => 50,
                default => 85,
            };
            $photo->depth_z = $photo->depth_z ?? -random_int(60, 420);
            $photo->rotation = $photo->rotation ?? random_int(-8, 8);
            $photo->width = $photo->width ?? 13;
            $photo->mobile_x = $photo->mobile_x ?? 0;
            $photo->mobile_y = $photo->mobile_y ?? 0;
            $photo->color = $photo->color ?? [
                'var(--green)', 'var(--cyan)', 'var(--orange)',
                'var(--purple)', 'var(--pink)', 'var(--yellow)',
            ][array_rand([
                'var(--green)', 'var(--cyan)', 'var(--orange)',
                'var(--purple)', 'var(--pink)', 'var(--yellow)',
            ])];
        });

        static::saved(function ($photo) {
            $photo->garantirArquivoDaGaleria();
        });
    }

    /**
     * Quando a imagem vem de um upload do admin (caminho em uploads/, que o
     * Tyro grava no disco público em storage/app/public/uploads), move o
     * arquivo para a pasta definitiva da galeria — em public/images/momentos
     * do Laravel e na cópia do site (front) — e guarda o caminho final no
     * banco. Sem isso o site pedia images/momentos/<hash>.jpg e recebia 404.
     */
    public function setImageAttribute($value): void
    {
        if (blank($value) || ! str_starts_with((string) $value, 'uploads/')) {
            $this->attributes['image'] = $value;

            return;
        }

        $nomeArquivo = basename($value);

        $this->attributes['image'] = $this->moverUploadParaGaleria($nomeArquivo)
            ? 'images/momentos/'.$nomeArquivo
            : $value;
    }

    /**
     * Recupera registros antigos cujo caminho aponta para images/momentos/...
     * mas cujo arquivo ficou preso em uploads/ (bug de versões anteriores) e
     * mantém a cópia do front em dia quando o arquivo já está no lugar.
     */
    private function garantirArquivoDaGaleria(): void
    {
        $caminho = (string) $this->image;

        if (blank($caminho)) {
            return;
        }

        if (file_exists(public_path($caminho))) {
            if (str_starts_with($caminho, 'images/momentos/')) {
                $this->espelharNoFront(public_path($caminho));
            }

            return;
        }

        if (! str_starts_with($caminho, 'images/momentos/')) {
            return;
        }

        $nomeArquivo = basename($caminho);

        if (! $this->moverUploadParaGaleria($nomeArquivo)) {
            return;
        }

        $novoCaminho = 'images/momentos/'.$nomeArquivo;

        if ($this->image !== $novoCaminho) {
            self::whereKey($this->getKey())->update(['image' => $novoCaminho]);
            $this->attributes['image'] = $novoCaminho;
        }
    }

    /**
     * Procura o upload pelo nome onde o admin pode tê-lo deixado
     * (public/uploads ou disco público do Laravel) e coloca o arquivo em
     * public/images/momentos/ e na cópia do site.
     */
    private function moverUploadParaGaleria(string $nomeArquivo): bool
    {
        $destinoDir = public_path('images/momentos');
        $destino = $destinoDir.'/'.$nomeArquivo;

        if (! is_file($destino)) {
            $origem = $this->localizarUpload($nomeArquivo);

            if ($origem === null) {
                return false;
            }

            if (! is_dir($destinoDir) && ! @mkdir($destinoDir, 0755, true) && ! is_dir($destinoDir)) {
                return false;
            }

            if (! @rename($origem, $destino) && ! @copy($origem, $destino)) {
                return false;
            }
        }

        $this->espelharNoFront($destino);

        return true;
    }

    private function localizarUpload(string $nomeArquivo): ?string
    {
        $disco = (string) config('tyro-dashboard.uploads.disk', 'public');
        $diretorio = trim((string) config('tyro-dashboard.uploads.directory', 'uploads'), '/');

        $candidatos = array_filter([
            public_path($diretorio.'/'.$nomeArquivo),
            storage_path('app/public/'.$diretorio.'/'.$nomeArquivo),
            $disco === 'public' ? null : Storage::disk($disco)->path($diretorio.'/'.$nomeArquivo),
        ]);

        foreach ($candidatos as $caminho) {
            if (is_file($caminho)) {
                return $caminho;
            }
        }

        return null;
    }

    /**
     * Em dev o site (Vite) usa public/ da raiz do monorepo; em produção
     * (site + admin no mesmo domínio) a pasta images/momentos fica ao lado do
     * núcleo do Laravel. Copia o arquivo para essas pastas quando existirem.
     */
    private function espelharNoFront(string $origem): void
    {
        $pastas = [
            base_path('../public/images/momentos'),
            base_path('../images/momentos'),
        ];

        foreach ($pastas as $pasta) {
            if (! is_dir(dirname($pasta))) {
                continue;
            }

            if (! is_dir($pasta) && ! @mkdir($pasta, 0755, true) && ! is_dir($pasta)) {
                continue;
            }

            $destino = $pasta.'/'.basename($origem);

            if (is_file($destino) && filesize($destino) === filesize($origem)) {
                continue;
            }

            @copy($origem, $destino);
        }
    }

    protected function invalidateCache(): void
    {
        Cache::forget('api.gallery_photos');
    }
}
