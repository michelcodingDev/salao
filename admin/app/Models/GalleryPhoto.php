<?php

namespace App\Models;

use App\Models\Traits\InvalidatesApiCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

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
            // Se o caminho da imagem não aponta para um arquivo real, tenta
            // resgatar o upload mais recente em uploads/ e movê-lo para o
            // caminho esperado em images/momentos/.
            if (blank($photo->image) || file_exists(public_path($photo->image))) {
                return;
            }

            $uploadsDir = public_path('uploads');
            if (! is_dir($uploadsDir)) {
                return;
            }

            $arquivos = array_filter(scandir($uploadsDir), function ($a) {
                return $a !== '.' && $a !== '..' && is_file($uploadsDir.'/'.$a);
            });

            if (empty($arquivos)) {
                return;
            }

            // Pega o arquivo mais recente (último modificação)
            usort($arquivos, fn ($a, $b) => filemtime($uploadsDir.'/'.$b) <=> filemtime($uploadsDir.'/'.$a));
            $maisRecente = $arquivos[0];
            $origem = $uploadsDir.'/'.$maisRecente;
            $destinoDir = public_path('images/momentos');
            $destino = $destinoDir.'/'.$maisRecente;

            if (! is_dir($destinoDir)) {
                mkdir($destinoDir, 0755, true);
            }

            if (rename($origem, $destino)) {
                // Atualiza o banco com o nome do arquivo movido
                self::where('id', $photo->id)->update(['image' => 'images/momentos/'.$maisRecente]);
            }
        });
    }

    /**
     * Quando a imagem vem de um upload temporário (caminho em uploads/),
     * move o arquivo para a pasta definitiva da galeria e armazena o
     * caminho correto no banco. Assim o site consegue carregar a foto.
     */
    public function setImageAttribute($value): void
    {
        if (blank($value)) {
            $this->attributes['image'] = $value;

            return;
        }

        // Já é um caminho definitivo da galeria: mantém como está
        if (str_starts_with($value, 'images/momentos/')) {
            $this->attributes['image'] = $value;

            return;
        }

        // Caminho de upload temporário: move para a galeria
        if (str_starts_with($value, 'uploads/')) {
            $nomeArquivo = basename($value);
            $origem = public_path($value);                 // admin/public/uploads/xxx
            $destinoDir = public_path('images/momentos');  // admin/public/images/momentos
            $destino = $destinoDir.'/'.$nomeArquivo;

            if (file_exists($origem) && ! file_exists($destino)) {
                if (! is_dir($destinoDir)) {
                    mkdir($destinoDir, 0755, true);
                }
                rename($origem, $destino);
            }

            $this->attributes['image'] = 'images/momentos/'.$nomeArquivo;

            return;
        }

        $this->attributes['image'] = $value;
    }

    protected function invalidateCache(): void
    {
        Cache::forget('api.gallery_photos');
    }
}
