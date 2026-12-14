"""Gera os ícones do site a partir da logo `public/images/logo-vila-renata.webp`.

Uso (Windows/PowerShell):
    python scripts/gerar-favicon.py

Saídas em `public/`:
    favicon.ico            (16/32/48 — fallback automático dos navegadores)
    favicon-32.png         (aba do navegador)
    favicon-192.png        (Android/desktop)
    favicon-512.png        (PWA / tela de abertura)
    apple-touch-icon.png   (iOS, 180x180, fundo opaco)

Por que: a logo é um lockup largo (1200x634) com fundo transparente. Em um
quadrado 1:1 ela ficaria pequena demais; por isso o logo é recortado no
conteúdo real (alpha) e centralizado sobre o fundo da paleta (#0B2E33),
mantendo a leitura em 16px.
"""

from pathlib import Path

from PIL import Image

ROOT = Path(__file__).resolve().parent.parent
SOURCE = ROOT / "public" / "images" / "logo-vila-renata.webp"
PUBLIC = ROOT / "public"

# Tinta da paleta (tokens em src/index.css) — mesmo fundo do favicon anterior.
BACKGROUND = (11, 46, 51, 255)  # #0B2E33
FILL_RATIO = 0.92


def load_logo() -> Image.Image:
    logo = Image.open(SOURCE).convert("RGBA")
    return logo.crop(logo.getbbox())


def build_icon(logo: Image.Image, size: int) -> Image.Image:
    """Logo centralizada em um quadrado opaco da cor da marca."""
    canvas = Image.new("RGBA", (size, size), BACKGROUND)

    max_side = size * FILL_RATIO
    width = round(max_side)
    height = round(logo.height * (width / logo.width))
    if height > max_side:
        height = round(max_side)
        width = round(logo.width * (height / logo.height))

    resized = logo.resize((width, height), Image.LANCZOS)
    canvas.alpha_composite(resized, ((size - width) // 2, (size - height) // 2))
    return canvas


def main() -> None:
    logo = load_logo()
    print(f"logo: {logo.width}x{logo.height}px")

    icon_512 = build_icon(logo, 512)
    icon_512.save(PUBLIC / "favicon-512.png")
    build_icon(logo, 192).save(PUBLIC / "favicon-192.png")
    build_icon(logo, 32).save(PUBLIC / "favicon-32.png")
    build_icon(logo, 180).convert("RGB").save(PUBLIC / "apple-touch-icon.png")

    # .ico com múltiplos tamanhos: o navegador escolhe o menor para a aba.
    icon_512.save(PUBLIC / "favicon.ico", sizes=[(16, 16), (32, 32), (48, 48)])

    for name in ("favicon.ico", "favicon-32.png", "favicon-192.png", "favicon-512.png", "apple-touch-icon.png"):
        path = PUBLIC / name
        print(f"gerado: {path.relative_to(ROOT)} ({path.stat().st_size} bytes)")


if __name__ == "__main__":
    main()
