# Salão de Festas — Landing

Landing page em React (Vite + React 19) para os pacotes de salão de festas.

## Conteúdo
Derivado do cardápio (`CARDÁPIOS.pdf`):
- **Pacotes:** Básico, Intermediário e Premium.
- **Itens:** salão com jogos de mesas e toalhas com cobre-manchas, buffets de frituras,
  hotdogs na hora, piscina de bolinha, cama elástica, pipoca e algodão doce,
  brinquedos infláveis, monitores, tobogã e futebol de sabão.
- **Valores:** a partir de R$ 1.699,00 (Básico) até R$ 3.199,00 (Premium).
- **Condições:** eventos de 30 a 60 convidados, duração de até 4 horas, pagamento com 30% de
  entrada e saldo até 5 dias antes do evento.

## Comandos
```bash
npm run dev    # dev server (http://localhost:5173)
npm run build  # build de produção
npm run preview
```

## Design
- **Marca:** logo *Espaço Vila Renata* em `public/images/logo-vila-renata.webp`
  (fundo transparente, obtida de `logo.JPEG`), usada no header e no rodapé.
- **Paleta:** cores extraídas da logo — verde `#70b808`, rosa `#f888c0`, amarelo
  `#f8e050`, roxo `#b878f0`, ciano `#60d0f0`, laranja `#f89838`, sobre papel
  `#eef7e5` e tinta `#0b2e33`. Tokens em `src/index.css`; decorações derivam deles
  via `color-mix` e textos sobre cores claras usam a tinta (WCAG AA).
- **Tipografia:** Fredoka (display) e Nunito (texto).
- **CSS semântico**, sem Tailwind: tokens, classes por componente e `color-mix` para
  variações da paleta.
- **Acessibilidade:** skip link, foco visível global, `aria-*` nos controles interativos,
  navegação por teclado e `prefers-reduced-motion` respeitado em todas as animações.

## Seções (ordem em `App.jsx`)
Hero → Espaço → Gastronomia → Momentos → Planos → Depoimentos → FAQ → Closing → Footer.

Destaques interativos:
- **Espaço (`Espaco.jsx`):** slider de tela dividida — foto da atração à esquerda, painel
  com contador, selo do pacote e texto à direita. Dots verticais no divisor, setas ↑/↓,
  teclado (←/→), swipe e CTA para os planos. As 6 fotos ficam em `public/images/espaco/`;
  a do futebol de sabão (Wikimedia Commons) exibe crédito CC BY 4.0 sobre a imagem.
- **Gastronomia (`Cardapio.jsx`):** cardápio com foto circular (que amplia no hover) e
  título display ao lado, carrossel de itens com setas, atalhos por categoria e painel com
  abas ("Visão geral" / "No pacote"), nota do Google e ações de WhatsApp/planos.
- **Momentos (`Momentos.jsx`):** mural de fotos estilo polaroid com parallax e lightbox.
- **Depoimentos (`Testimonials.jsx`):** roda 3D com swipe, setas e teclado.

## Estrutura do Projeto
```
src/
├── App.jsx
├── index.css          → design tokens + base + componentes
├── main.jsx
├── data/
│   ├── packages.js    → pacotes e valores
│   ├── site.js        → dados do site: cardápio, fotos, FAQ, contato
│   └── testimonials.js→ depoimentos da roda 3D
└── components/
    ├── Header.jsx
    ├── Hero.jsx
    ├── Espaco.jsx
    ├── Cardapio.jsx      → cardápio interativo da seção Gastronomia
    ├── Gastronomia.jsx   → seção que renderiza o cardápio
    ├── SmartImage.jsx    → imagem com fallback para placeholder
    ├── Momentos.jsx
    ├── Plans.jsx
    ├── GuestsPicker.jsx
    ├── Testimonials.jsx
    ├── Faq.jsx
    ├── Closing.jsx
    └── Footer.jsx
```

## Fotos
- `public/images/cardapio/` — fotos do cardápio (`buffet`, `frituras`, `hotdogs`,
  `pipoca`, `algodao`), baixadas do Pexels e servidas localmente. `carne.jpg` ficou
  órfã após a remoção da carne na brasa.
- `public/images/momentos/` — 9 fotos do mural.
- `public/images/hero.jpg` — foto de fundo full-width do Hero, com o texto sobreposto
  (1920px, Pexels 12689074, de Vidal Balielo Jr.): salão de festas infantil com mesas,
  parquinho/escalada e lanternas. O painel decorativo à esquerda fica sob o texto e o
  degradê escuro do hero; o foco da foto é o salão e o brinquedo à direita. (Trocada na
  Tarefa 106; a anterior era a Pexels 16935993, do mesmo salão do slider do Espaço.)
  Desde a Tarefa 114, porém, o fundo do hero é o **vídeo real** `public/videos/hero.mp4`
  (19,5s, retrato 576×1024, loop mudo) com overlay transparente em camadas sobre ele;
  esta foto permanece como fallback (poster em `prefers-reduced-motion`/sem JS) e no `og:image`.
- `public/images/espaco/` — 6 fotos do slider do Espaço (1200px, do Pexels), uma por
  atração: `salao`, `piscina`, `cama-elastica`, `inflaveis`, `toboga` e `futebol-sabao`.
  A foto `futebol-sabao.jpg` é de Ninaras (Wikimedia Commons, CC BY 4.0) e o crédito é
  exibido sobre a foto, com link para a origem.
- `public/images/` — imagens antigas do espaço/hero e das seções removidas
  (`bebidas-*.jpg`, `gastronomia-*.jpg`, `espaco-*.jpg`, `espaco-hero-*.jpg`), sem uso.

Para trocar uma foto, substitua o arquivo mantendo o mesmo nome e a referência em
`src/data/site.js`.

## SEO
- `index.html` inclui meta tags (description, keywords, author, robots, theme-color), canonical, Open Graph (type/site_name/title/description/url/image/image:alt/locale) e Twitter card (summary_large_image).
- Domínio real: `https://espaçovilarenata.com.br/` — nas URLs absolutas de SEO (canonical, `og:url`, `og:image`, `twitter:image`, `public/sitemap.xml`, `public/robots.txt`) é usada a forma ASCII/punycode `https://xn--espaovilarenata-hmb.com.br/` (mesmo domínio, formato exigido por crawlers e pelo protocolo de sitemap).
- `og:image` e `twitter:image` apontam para a imagem local `images/hero.jpg` (via URL absoluta).
- Criados `public/sitemap.xml` e `public/robots.txt`.
- Credenciais do admin (e-mail/senha) estão em `.env.example` e na seção Admin abaixo.

## Admin — Painel administrativo (Laravel + TyroLabs)

- **Login de acesso (painel):**
  - **Local:** `http://localhost:8000/dashboard`
  - **Produção:** `https://espacovilarenata.42web.io/dashboard` (InfinityFree — API pública em `/api/v1/*`; estrutura site+admin na raiz, ver seção abaixo. O subdomínio `https://adminvilarenata.42web.io/dashboard` também responde o mesmo painel.)
- **E-mail de acesso:** `admin@salao.com` (papéis `admin` + `super-admin` — acesso total aos menus de conteúdo)
- **Senha de acesso:** `Vila@2BDE597EEEAE26!` (trocar no primeiro acesso; as credenciais também estão em `.env.example`)
- **Login do editor (somente-conteúdo):** `http://localhost:8000/login` — `editor@salao.com` / `admin123456` (papel `editor`; após entrar, vê apenas o menu **Recursos** — Atrações, Cardápio, Galeria, Planos, Depoimentos, FAQs, Configurações do Site, Vídeos — sem Painel/Perfil/Mídia/admin; trocar a senha no primeiro acesso em produção)
- O painel (TyroLabs) expõe os CRUDs de conteúdo (attractions, menu_items, gallery_photos,
  packages, package_features, testimonials, faqs, site_settings) e configurações.
- A API pública (`/api/v1/*`) é somente leitura; a escrita de conteúdo fica no painel.

## Produção — InfinityFree (site + admin no mesmo domínio)

- **Laravel publicado:** `https://adminvilarenata.42web.io/` — raiz do Laravel, API em `/api/v1/*` e painel em `/dashboard`
  (verificado em 18/12/2026: API devolvendo o conteúdo real do banco e TyroLabs carregando).
- **Estrutura definitiva (o host limita a criação de subdomínios):** site e admin **no mesmo domínio/pasta** —
  front na raiz e Laravel em `/admin/`, para o fetch ser same-origin:

  ```
  htdocs/
  ├── index.html, assets/, images/, videos/...   ← front (site.zip) na raiz
  ├── admin/                                      ← public/ do Laravel adaptado
  │     index.php (aponta para ../painel), .htaccess (RewriteBase /admin/)
  └── painel/                                     ← núcleo do Laravel (sem public/)
        .htaccess (deny-all — sem acesso web ao código/.env)
  ```

  - Front consome a API em `/admin/api/v1` (**relativo** — build com `VITE_API_URL=/admin/api/v1`);
    painel em `https://espacovilarenata.42web.io/admin/dashboard`;
    `APP_URL=https://espacovilarenata.42web.io/admin` no `.env` do servidor (modelo em `admin/.env.production.example`).
  - Artefatos prontos em `deploy-infinityfree/` (`admin/` adaptado, `painel/.htaccess`) e passo a passo
    completo em `deploy-infinityfree/INSTRUCOES.txt`. O subdomínio `adminvilarenata` pode ser abandonado
    depois que essa estrutura estiver no ar.
- **CORS (`admin/config/cors.php`):** origens permitidas `https://espacovilarenata.42web.io`,
  `https://adminvilarenata.42web.io` e localhost `5173`/`4173` (paths `api/*`), validado localmente
  (GET devolve o header específico; origem estranha não recebe; preflight 204).
  **Cross-origin front→API não funciona no InfinityFree:** o anti-bot responde ao fetch de outra origem com a
  página de desafio JS (sem `Access-Control-Allow-Origin`) antes de a requisição chegar ao PHP — verificado via
  CDP em 18/12/2026. Por isso front e API ficam no mesmo domínio.
- **Banco de dados:** dump local `admin/database-export.sql` (MySQL, 32 tabelas/107 registros, importação
  testada) — arquivo **gitignored, nunca commitar** (contém usuário/sessões); importar no MySQL do host.
  Login do painel: ver seção Admin acima (trocar a senha no primeiro acesso em produção).
- **Pacotes locais (não versionados):** `site.zip` (front p/ estrutura `/admin/`), `admin.zip` (upload do Laravel)
  e **`site-admin-raiz.zip`** — zip único com front + núcleo do Laravel + `index.php`/`.htaccess` fundidos de
  `deploy-infinityfree/raiz/` para extrair **direto na raiz do htdocs** (front em `/`, painel em `/dashboard`,
  API em `/api/v1` relativo). O zip **não** contém `.env` (o do servidor é preservado; `APP_URL` sem `/admin`
  nessa estrutura) nem o dump do banco. Passo a passo na variante raiz em `deploy-infinityfree/INSTRUCOES.txt`.

## Arquivos para upload via FTP

Ao publicar/atualizar no host (InfinityFree ou similar), envie via FTP os seguintes arquivos e pastas da raiz do projeto:

```
htdocs/                            ← raiz do site (front React)
├── index.html
├── assets/                        ← JS/CSS gerados pelo `npm run build`
├── images/                        ← imagens do site (hero.jpg, cardapio/, espaco/, momentos/)
│   ├── hero.jpg
│   ├── hero-poster.jpg
│   ├── cardapio/
│   ├── espaco/
│   └── momentos/                  ← fotos da galeria (inclui torre-de-brinquedo.jpeg)
├── videos/                        ← vídeos (hero.mp4 etc.)
├── sitemap.xml
├── robots.txt
├── favicon.ico                    ← e outros favicons
└── ...outros arquivos estáticos da raiz

admin/                             ← Laravel adaptado (public/ do Laravel)
├── index.php                      ← aponta para ../painel
├── .htaccess                      ← RewriteBase /admin/
└── ...demais arquivos do public/

painel/                            ← núcleo do Laravel (sem public/)
├── app/, config/, database/, resources/, routes/, lang/
├── artisan, composer.json, etc.
├── .htaccess                      ← deny-all (sem acesso web ao código/.env)
└── ...demais pastas do Laravel
```

**Não enviar via FTP:**
- `.env` (o do servidor já está configurado; nunca sobrescrever)
- `vendor/`, `node_modules/`, `dist/`, `storage/` (exceto se for reimportar o banco)
- `database-export.sql` (contém dados sensíveis — importar manualmente no MySQL do host)
- Arquivos de teste/debug (`teste-env.php`, `teste-upload.php`, scripts/)

**Após o upload:**
1. Importar `admin/database-export.sql` no MySQL do host (se for instalação limpa)
2. Verificar `APP_URL` no `.env` do servidor
3. Acessar `/admin/dashboard` para confirmar que o painel carregou
4. Acessar o site e conferir que a API responde em `/api/v1/site`

## Validação
- ✅ `npm run build` — passa sem erros (49 módulos · CSS ~54 kB · JS ~265 kB)
- ✅ Dev server — `http://localhost:5173`
- ✅ Preview produção — `http://localhost:3000`

## Commits e restauração (regra obrigatória)

Sempre que for fazer um ajuste, correção ou criar uma nova feature, **commit antes de começar**. Só assim é possível restaurar o estado anterior com `git checkout` / `git reset` se algo der errado.

- Nunca deixe trabalho solto no working tree ao final de uma sessão.
- Use Conventional Commits (`feat:`, `fix:`, `chore:`, `docs:`, `refactor:`, `test:`, `style:`), mensagem curta no imperativo em português.
- Um commit por tarefa, enxuto.
- Fluxo: `feature/<slug>` (a partir de `develop`) → merge em `develop` → `release/*` → merge em `main` + tag.
- Antes de qualquer alteração: `git status` para conferir o working tree.

## Pendências conhecidas
- WhatsApp ainda com número placeholder (`CONTACT.whatsappNumber` em `src/data/site.js`).
- Imagens não referenciadas em `public/images/` (`bebidas-*.jpg`, `gastronomia-*.jpg`,
  `espaco-*.jpg`, `espaco-hero-*.jpg`, `cardapio/carne.jpg`).
- Imagens do slider do Espaço ainda em `.jpg` (~1 MB no total) — converter para `.webp`.
- Backend/API de conteúdo ainda não existe (em criação na pasta `admin`, Laravel).
- ⚠️ **Bloqueio Crítico:** Menu de CRUDs no admin (`http://localhost:8000/dashboard`) não está visível, apesar dos recursos estarem definidos em `admin/config/tyro-dashboard.php`. Requer diagnóstico de logs e verificação de rotas (`php artisan route:list`).
