# Histórico da Conversa — Salão de Festas

**Data de início:** Sat Dec 19 2026  
**Agente:** Michel Senior — Agente Fullstack Sênior  
**Modelo:** Nemotron 3.5 Lightning 30B A3B  

---

## Visão Geral

Projeto: Landing page Salão de Festas — React 19 + Vite + Laravel + Tyro Dashboard  
Objetivo: Finalizar o projeto com painel admin, role-based login, traduções PT-BR, upload de mídia e melhorias de UX.

---

## Tarefas Concluídas (T141 → T145)

| Tarefa | Título | Status | Descrição Resumida |
|--------|--------|--------|-------------------|
| T141 | Planos: Título/Subtítulo + repetível "O que terá no plano" | ✅ | Campo `features_repeater` no formulário; selos Ativo Sim/Não (verde/amarelo); lista só Título/Subtítulo/Ativo |
| T142 | Ordem arrastada persiste ao atualizar e reflete no site | ✅ | `sortable => true` nos campos sort_order; relação `Package::features()` ordenada por `sort_order, id`; índice redireciona para `sort_by=sort_order` |
| T143 | Botões Criar/Atualizar do admin via AJAX (padrão do login) | ✅ | Envio via `fetch` com estado `loading` no botão ("Salvando..."), desabilitado, erros exibidos sem recarregar; redireciona na sucesso |
| T144 | Hero editável no admin (Configurações do Site: hero_title/hero_lead) | ✅ | Campos `hero_title`/`hero_lead` adicionados no `tyro-dashboard.php`; frontend lê de `site_settings` com fallback |
| T145 | Erro ao atualizar plano no admin investigado | ✅ | Teste `UpdatePackageTest.php` criado; editor consegue `PUT /dashboard/resources/packages/{id}`; bug `formatPrice` identificado e corrigido |

---

## Bug Crítico Corrigido: `formatPrice`

**Problema:** `Uncaught TypeError: Cannot read properties of undefined (reading 'toLocaleString')` no `packages.js:69` — impedía o carregamento da seção Planos.

**Solução:** Adicionar checagem de `null`/`undefined` no `formatPrice` em `src/data/packages.js`:
```js
export function formatPrice(value) {
  if (value === undefined || value === null) return "R$ 0,00";
  return value.toLocaleString("pt-BR", {
    style: "currency",
    currency: "BRL",
  });
}
```

---

## Decisões Arquiteturais Principais

1. **Tyro Dashboard overrides** — Nunca editar arquivos vendor; usar `resources/views/vendor/tyro-dashboard/` para views parciais (`index`, `create`, `edit`, `partials/styles`)
2. **Config via `tyro-dashboard.php`** — Adicionar `sortable => true`, novos campos (`hero_title`, `hero_lead`) e features repeater sem tocar no código core
3. **Banco local intacto** — Trabalhar com `RefreshDatabase` nos testes; migration `2026_12_19_163021_add_video_file_to_videos_table` já aplicada
4. **Cache** — Remover cache de config local (`config_cache_existe: False`) para evitar wipe de banco real nos testes; sempre `php artisan config:clear && php artisan config:cache` em produção
5. **Role-based access** — Admin: acesso total a todos os menus; Editor: só o menu **Recursos** (Atrações, Cardápio, Galeria, Planos, Depoimentos, FAQs, Configurações do Site, Vídeos)
6. **Paleta da logo Espaço Vila Renata** — Cores extraídas (`verde #70b808`, `rosa #f888c0`, `amarelo #f8e050`, `roxo #b878f0`, `ciano #60d0f0`, `laranja #f89838`, `papel #eef7e5`, `tinta #0b2e33`) vivem em `src/index.css`

---

## Arquivos Mais Relevantes Modificados

### Backend (Laravel + Tyro)
- `admin/config/tyro-dashboard.php` — config principal; `sortable => true`; campos hero; `site_settings` com `hero_title`/`hero_lead`
- `admin/app/Models/Package.php` — relação `features()` ordenada por `sort_order, id`
- `admin/app/Models/Traits/InvalidatesApiCache.php` — sincronização de cache
- `admin/resources/views/vendor/tyro-dashboard/resources/index.blade.php` — lista com miniaturas, dropdown, drag-handle; ordenação padrão
- `admin/resources/views/vendor/tyro-dashboard/resources/create.blade.php` + `edit.blade.php` — formulários com dropzone e repeater de features + AJAX submit
- `admin/resources/views/vendor/tyro-dashboard/partials/styles.blade.php` — badges Sim/Não (.badge-success/.badge-warning); repeater CSS; erros de formulário
- `admin/tests/Feature/ResourceTablesTest.php` — cobertura de tabelas com badges Sim/Não
- `admin/tests/Feature/PackagesFeaturesTest.php` — cobertura de Planos features e repetível
- `admin/tests/Feature/UpdatePackageTest.php` — teste de update de plano (T145)

### Frontend (React + Vite)
- `src/components/Hero.jsx` — agora usa `{heroTitle}` e `{heroLead}` do contexto; fallback aos textos originais
- `src/lib/SiteContext.jsx` — passa a ler `hero_title`/`hero_lead` de `site_settings`; filtro alargado para incluir essas chaves
- `src/data/packages.js` — `formatPrice` com checagem de segurança
- `src/index.css` — tokens da paleta; badges `.table-container .badge-success/.badge-warning`

### Testes
- `admin/tests/Feature/ResourceTablesTest.php` → ✅ 7 testes / 37 assertions (T142)
- `admin/tests/Feature/PackagesFeaturesTest.php` → ✅ 9 testes / 47 assertions (T141)
- `admin/tests/Feature/UpdatePackageTest.php` → ✅ 1 teste / 3 assertions (T145)

---

## Estado Atual do `develop`

- **17 commits à frente** de `origin/develop`
- **Build:** `npm run build` ✅ (8.98s, 49 módulos, CSS ~64 kB, JS ~270 kB)
- **Testes:** `php artisan test` → ✅ 27 testes / 126 assertions (pacote combinado)
- **Banco local:** users=2, packages=3, gallery=9, videos=3 — intacto após todos os testes
- **Ready para produção:**
  - `php artisan migrate` + `php artisan storage:link`
  - `APP_LOCALE=pt_BR` no `.env` de produção
  - `php artisan config:clear && php artisan config:cache`
  - Push `develop` → produção

---

## Próximos Passos (Produção)

1. Subir código para o servidor de produção
2. Rodar `php artisan migrate` (nova migration de `video_file` se não existir)
3. `php artisan storage:link` (para uploads de vídeos/fotos)
4. Definir `APP_LOCALE=pt_BR` no `.env` de produção
5. Renovar caches: `php artisan config:clear && php artisan config:cache`
6. Verificar `APP_URL` no `.env` de produção (pode ser `https://espacovilarenata.42web.io/admin`)
7. Testar login admin (`admin@salao.com` / `Vila@2BDE597EEEAE26!`) e login editor (`editor@salao.com` / `admin123456`)

---

## Pendências Conhecidas ( desta conversa )

- ⚠️ Erro `formatPrice` já corrigido — bug existente que afetava o carregamento da seção Planos
- ⏸️ WhatsApp ainda com número placeholder (`CONTACT.whatsappNumber` em `src/data/site.js`)
- ⏸️ Deploy em produção — aguarda aprovação/configuração do host
- ⏸️ Imagens não referenciadas em `public/images/` (`.jpg` antigos) — limpeza posterior

---

**Fim do histórico.**  
Este arquivo serve como registro da sessão de trabalho para consulta futura caso a conversa seja fechada ou o contexto seja perdido.