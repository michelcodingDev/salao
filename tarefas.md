# Tarefas do Projeto Salão de Festas

> **Regra do projeto:** toda tarefa solicitada é registrada neste arquivo, com status
> (⬜ Pendente / 🔄 Em andamento / ✅ Concluída / ⏸️ Bloqueada), descrição e resultado.
> O README é a visão geral; este arquivo é o histórico operacional.
>
> **Fila de execução (FIFO):** toda nova tarefa entra no **fim da fila** e **nunca
> interrompe** a tarefa em andamento. Ao concluir a atual, o agente assume automaticamente
> a próxima ⬜ da fila (Fila → Backlog), registra o resultado e segue para a seguinte.
> Itens que dependem de decisão do cliente (fotos reais, número do WhatsApp, deploy) ficam
> ⏸️ bloqueados e são pulados sem travar a fila.

## Fila Atual (ordem de execução)

1. ✅ Remover código morto (`Packages.jsx`, `Details.jsx`, `Gallery.jsx`) e CSS órfão — Tarefa 53
2. ✅ Criar a pasta `admin` com Laravel + Laravel Boost, CRUDs (Espaço, Gastronomia, Galeria, Planos, Depoimentos, FAQ, Configurações) e API v1 — Tarefa 54
3. ✅ Instalar o painel administrativo TyroLabs no `admin` — Tarefa 55
4. ✅ Remover imagens não referenciadas em `public/images/` (`bebidas-*.jpg`, `gastronomia-*.jpg`, `espaco-*.jpg`, `espaco-hero-*.jpg`, `cardapio/carne.jpg`) — Tarefa 57
5. ✅ Converter as imagens do slider (`espaco/*.jpg`) para `.webp` e reduzir o peso (~1 MB) — Tarefa 58
6. ✅ Remover classes Tailwind mortas no JSX — Tarefa 59 (`Plans.jsx` etc.)
7. ✅ Adicionar SEO (meta tags, Open Graph, sitemap) — Tarefa 60
8. ✅ Implementar formulário de contato — Tarefa 61
9. ✅ Testes unitários dos componentes — Tarefa 62
10. ⏸️ Integrar WhatsApp real — aguarda número do cliente (`CONTACT.whatsappNumber`)
11. ⏸️ Substituir fotos de banco por fotos reais do salão — aguarda material do cliente
12. ⏸️ Deploy em produção — aguarda aprovação
13. ✅ Criar posts usando os mesmos conteúdos anteriores — Tarefa 13
14. ✅ Escrever credenciais do admin no README — Tarefa 63
15. ✅ Popular conteúdo no admin (ContentSeeder) + corrigir imagens `.webp` e galeria — Tarefa 64
16. ✅ Auditar README.md e tarefas.md e apontar inconsistências — Tarefa 65
17. ✅ Diagnosticar erro "conexão com localhost recusada" e subir o dev server — Tarefa 66 (API não subiu; ver Tarefa 68)
18. ✅ Deixar a paleta do site mais infantil, mantendo tokens centralizados em `src/index.css` — Tarefa 67
19. ✅ Subir a API v1 em 8000 (o `php artisan serve` iniciou com atraso; endpoint responde 200) — Tarefa 68
20. ✅ Corrigir página em branco quando a API falha — Tarefa 69 (descoberta na validação da T67)
21. ✅ Corrigir título da seção Vídeos estourando a largura em 390px — Tarefa 70
22. ✅ Corrigir teste de Posts que renderiza skeleton em vez dos posts — Tarefa 71
23. ✅ Corrigir `TypeError: Cannot read properties of undefined (reading 'name')` em `Cardapio.jsx` — Tarefa 72 (regressão da T69)
24. ✅ Refinar a paleta infantil usando skills de design (direção visual intencional, contraste e sistema de tokens) — Tarefa 73
25. ✅ Diagnosticar e corrigir conteúdo que não aparecia (todas as requisições `rejected`) — Tarefa 74
26. ✅ Mostrar um estado de carregamento enquanto a API não responde — Tarefa 75
27. ✅ Refinar o loading: skeleton com forma da página, feedback discreto e transição suave — Tarefa 76
28. ✅ Adotar Git Flow para todos os commits e versionar o estado atual — Tarefa 77 (bootstrap em `develop` + branch `main` de produção)
29. ✅ Melhorar o visual do rodapé do site com as cores do CARDÁPIOS.pdf — Tarefa 78
30. ✅ Verificar `logo.jpeg`, tornar o fundo transparente, adicionar ao site e ajustar as cores para combinar com a logo — Tarefa 79
31. ✅ Substituir o verde da seção "Pronto para a festa" por um fundo com todas as cores da logo — Tarefa 80
32. ✅ Melhorar o fundo da galeria "Momentos que viram lembrança" — Tarefa 81
33. ✅ Criar um design melhor para a seção de Vídeos — Tarefa 82
34. ✅ Aumentar a logo no topo do site — Tarefa 83
35. ⬜ Corrigir as divergências entre README.md e tarefas.md e o estado real do projeto (seções em App.jsx, estrutura do projeto, paleta/tokens, números de build, pendências conhecidas, fila e backlog, IDs duplicados) — Tarefa 84
36. ✅ Fazer a seção Vídeos um carrossel no mobile e tablet (em vez de empilhar/2 colunas lado a lado) — Tarefa 85
37. ✅ Centralizar o conteúdo do rodapé no mobile (stack/columns deixa de valer em telas pequenas) — Tarefa 86
38. ✅ Fazer a seção Galeria (Momentos) um slide mostrando 3 imagens por slide no tablet e celular, mantendo o design — Tarefa 87
39. ⬜ Fazer o hero uma vídeo e garantir que o vídeo cubra o header também — Tarefa 88 (vídeo no hero executado na T114; falta cobrir o header)
40. ✅ Aprimorar o SEO do site para produção (domínio real, Open Graph, sitemap, robots, credenciais do admin fora do README) — Tarefa 89
41. ✅ Colocar a logo Penseclick no rodapé, na linha final (footer-fine), com o texto "Desenvolvido por ..." — Tarefa 90
42. ✅ Alinhar verticalmente o texto "Desenvolvido por" ao centro da logo Penseclick (sem diminuir a logo) — Tarefa 91
43. ✅ Usar a forma ASCII (punycode) do domínio nas URLs absolutas de SEO — Tarefa 92
44. ✅ Usar a logo Espaço Vila Renata como favicon do site — Tarefa 93
45. ⏸️ Colocar o site no ar — Tarefa 94 (preview local no ar; deploy público bloqueado: sem host/remote/DNS configurados)
46. ✅ Mudar o verde do rodapé para algo que combine — Tarefa 95
47. ✅ Refazer a cor do rodapé: cliente não gostou do claro — Tarefa 96 (fundo roxo escuro)
48. ✅ Melhorar as cores das seções — Tarefa 97 (sistema calmo e ritmado sobre --paper)
49. ✅ Cores das seções visíveis demais para serem sutis — Tarefa 98 (faixas pastel por seção; T97 ficou imperceptível)
50. ✅ Cada dobra com cor diferente — Tarefa 99 (Planos e FAQ ganham cor própria)
51. ✅ Distinguir Galeria de Gastronomia — Tarefa 100 (Momentos rosa → ciano)
52. ✅ Melhorar as cores da seção Perguntas frequentes — Tarefa 101
53. ✅ Melhorar as cores da seção Vídeos — Tarefa 102
54. ✅ Deixar a logo da Penseclick maior — Tarefa 103
55. ✅ Clique na logo Penseclick abre WhatsApp (51) 98100-3900 — Tarefa 104
56. ✅ Deixar o design da FAQ melhor — Tarefa 105 (duas colunas, indicador +/×, primeiro item aberto)
57. ✅ Trocar a imagem do hero por foto de banco gratuito que combine — Tarefa 106
58. ✅ Mudar a cor do header — Tarefa 107 (roxo escuro, moldura com o rodapé)
59. ✅ Melhorar layout mobile da Gastronomia — Tarefa 108
60. ✅ Deixar a seção Vídeos mais bonita — Tarefa 109 (cards capa cheia, sombra adesivo, play sem pulso infinito)
61. ✅ Corrigir página rolando ao clicar no vídeo — Tarefa 110 (trava html+body e foco sem scroll no modal)
62. ✅ Modal do vídeo não abre após a T110 — Tarefa 111 (foco protegido, sem touch-action none, card inteiro clicável)
63. ✅ Modal do vídeo renderiza fora da tela (containing block do .site-content) — Tarefa 112
64. ✅ Colocar o dev local no ar (Vite 5173 + Laravel 8000), sem push/deploy — Tarefa 113
65. ✅ Vídeo de fundo no hero (WhatsApp Video 2026-12-14) com overlay transparente, no lugar da foto — Tarefa 114 (executa a parte "hero em vídeo" da Tarefa 88)
66. ✅ Corrigir vídeo do hero que não tocava (só aparecia a imagem) — Tarefa 115
67. ✅ Deixar o fundo do hero mais bonito + botão de som do vídeo (player liga/desliga áudio) — Tarefa 116
68. ✅ Trocar o fade branco transparente da base do hero por degradê roxo da paleta — Tarefa 117
69. ✅ Deixar o vídeo do hero aparecendo mais (overlay mais leve, vídeo mais vivo) — Tarefa 118
70. ✅ Verificar o `README.md` e fazer push do projeto (`develop` → `origin`) — Tarefa 119
71. ✅ Corrigir o erro do MCP `laravel-boost` ("failed: Request timed out") — Tarefa 120
72. ✅ Colocar o site em produção — Tarefa 121 (site + admin na raiz de `espacovilarenata.42web.io` verificados ao vivo)
73. ✅ Criar usuário administrador com acesso total aos menus do painel — Tarefa 122
74. ✅ Corrigir `Route [admin.videos.index] not defined` e proteger o CRUD de vídeos com autenticação — Tarefa 123
75. ✅ Traduzir a página de login do admin para português — Tarefa 124
76. ✅ Usuário de conteúdo vendo só o menu Recursos (editor) — Tarefa 125
77. ✅ Informar a senha do editor e registrá-la no README — Tarefa 126
78. ✅ Garantir usuário que só vê os menus necessários para alimentar o site (editor) — Tarefa 127
79. ✅ Corrigir o erro do MCP `laravel-boost` — Tarefa 128
80. ✅ Login com logo Espaço Vila Renata e cor de fundo combinando com a logo — Tarefa 129
81. ✅ Opção de mostrar senha no login (toggle mostrar/ocultar) — Tarefa 130
82. ✅ Traduzir mensagens de erro de autenticação para PT-BR ("These credentials do not match our records." etc.) — Tarefa 131
83. ✅ Logo Espaço Vila Renata no painel admin (sidebar) — Tarefa 132
84. ✅ Redirect pós-login para `/dashboard` (hoje cai na welcome em `/`) — Tarefa 133
85. ✅ Corrigir logo invisível no login em tema escuro (logo_dark) — Tarefa 134
86. ✅ Corrigir logo quebrada no servidor local (router do PHP devolvendo HTML) — Tarefa 135
87. ✅ Registrar o login do editor (somente-conteúdo) no README — Tarefa 136
88. ✅ Restaurar banco local apagado por testes com config cacheada + trava anti-wipe — Tarefa 137
89. ✅ Melhorar tabelas do admin: visual, menos colunas e miniatura nas listas com imagem — Tarefa 138
90. ✅ Vídeos: aceitar URL do YouTube ou upload de arquivo — Tarefa 139
91. ✅ Tipo `self` automático no upload de vídeo + corrigir arrastar para reordenar — Tarefa 140
92. ✅ Planos: colunas Título/Subtítulo + campo repetível do que terá no plano (botão +) — Tarefa 141
93. ✅ Ordem arrastada persiste ao atualizar e reflete no site (sort_order ordenável + API por sort_order) — Tarefa 142
94. ✅ Botões Criar/Atualizar do admin via AJAX (padrão do login) — Tarefa 143
95. ✅ Hero editável no admin (Configurações do Site: hero_title/hero_lead) — Tarefa 144
96. ✅ Erro ao atualizar plano no admin investigado — Tarefa 145
97. ✅ Vídeo principal no hero (marca no admin) — Tarefa 146
98. ✅ Upload de vídeo com dropzone arrastar/clique no admin — Tarefa 147
99. ✅ Capura automática de capa no model Video — Tarefa 148
100. ✅ Configurações do Site em página única + link da sidebar + redirect da URL legada — Tarefa 149
101. ✅ Upload de vídeo do hero (arrastar/clique) em Configurações do Site + React buscando o vídeo do banco — Tarefa 150
102. ✅ Spinner de loading em todos os botões "Salvando…" — Tarefa 151
103. ✅ Capa automática nos vídeos (frame capturado no navegador) — Tarefa 152
104. ✅ Coluna "Ativo" com labels verde/amarelo (Ativo/Inativo) nas tabelas — Tarefa 153
105. ✅ Vídeos no site: carrossel no desktop/tablet quando passarem de 3 — Tarefa 154
106. ✅ Correção: cache `api.site` não invalidava conteúdo novo (vídeos atrasados no site) — Tarefa 155
107. ✅ Setas no carrossel de vídeos quando passarem de 3 — Tarefa 156
108. ✅ Toggle "Ativo" substituído por interruptor visual usando palette do projeto — Tarefa 158
109. ✅ Toggle "Ativo" agora aplica nos recursos Tyro (atrações, cardápio, galeria, planos, depoimentos) via `model-form.blade.php` — Tarefa 159
110. ✅ Corrigir drag and drop de upload de vídeo no admin (videos/create) — arrastar não funciona, só clica ao selecionar — Tarefa 160
111. ✅ Gerar novo site-admin-raiz.zip com as alterações atuais do front (React build) + núcleo do Laravel (admin/) para deploy na raiz do htdocs — Tarefa 161
112. ✅ Carrossel de 1 slide por página na seção Planos no mobile (grade de 3 colunas mantida no desktop) — Tarefa 162
113. ✅ Corrigir preço "R$ 0,00" no Básico no site (cache `api.site` com JSON duplo-encoded) e normalização de `prices` no admin — Tarefa 163
114. ✅ Gastronomia mobile e desktop no layout do print `buffet_mobile.png` (hero com foto de fundo + barra de categorias), mantendo as cores e os textos do site — Tarefa 164
115. ✅ Corrigir sombra do card do plano anterior vazando no carrossel de Planos no mobile (print `plan1.png`) — Tarefa 165
116. ✅ Melhorar as setas do carrossel de Planos no mobile (botões circulares com ícone SVG, mesmo estilo das setas de vídeos) — Tarefa 166
117. ✅ Seção Cardápio no layout do print `cardapio.png` (carrossel de cards com foto, selo, nome, descrição e ação), mantendo os textos e as cores do site — Tarefa 167
118. ✅ Cardápio: grade com todos os cards no desktop e carrossel com scroll-snap/setas apenas no mobile — Tarefa 168
119. ✅ Cardápio mobile: 1 card por página, sem overflow horizontal e contador de páginas (print `cardapiobug.png`) — Tarefa 169
120. ✅ Vídeos mobile: setas simétricas sobre as bordas do card (a da esquerda igual à da direita) e 1 vídeo por página — Tarefa 170
121. ✅ Planos mobile: setas no meio do card, meio para fora do box (estilo das setas de vídeos), com o contador abaixo — Tarefa 171
122. ✅ Galeria: 2 fotos por página no carrossel mobile/tablet — Tarefa 172
123. ✅ Espaço mobile: layout igual à imagem `buffet_mobile.png` (card com foto de fundo, texto sobreposto, CTA, indicadores e abas com miniaturas embaixo), mantendo cores do layout e textos — Tarefa 173
124. ✅ Cardápio/Pacotes: seletor de convidados redesenhado (valor atual em destaque + controle segmentado de 4 colunas) — Tarefa 174
125. ✅ Espaço mobile (revisão da T173): foto limpa, sem texto/botões/overlay por cima; painel com textos e CTA abaixo da foto e abas de miniaturas — Tarefa 175
126. ✅ Espaço: remover a animação/classe `palco-texto-inner` do texto do palco — Tarefa 176
127. ✅ Espaço mobile: sem `palco-contador` e sem `palco-texto` (título/descrição), `palco-selo` no topo da imagem e botão "Ver pacotes" full width — Tarefa 177
128. ✅ Espaço mobile: títulos das miniaturas (abas de atração) maiores — Tarefa 178
129. ✅ Espaço mobile: títulos das miniaturas ainda maiores (pedido repetido) — Tarefa 179
130. ✅ Galeria: foto "Torre de brinquedo" não aparecia em Momentos (caminho quebrado no banco + upload do admin não movido do storage) — Tarefa 180
- **Resultado:** ZIP reconstruído do zero a partir do site-admin-raiz.zip existente + TODO o conteúdo do admin/ local (exceto vendor/, node_modules/, storage/, .env, .env.*, database-export.sql, criar-usuario-admin.sql, testes/debug, configs locais). Inclui: front React (index.html, assets/, images/, videos/, favicons, sitemap.xml, robots.txt) + núcleo Laravel completo (app/, config/, database/, resources/, routes/, lang/, public/, artisan, composer.json, etc.) + entrypoints da raiz (index.php, .htaccess). Customizações de login incluídas: resources/views/vendor/tyro-login/login.blade.php (PT-BR, logo Espaço Vila Renata, toggle mostrar senha), layouts/auth.blade.php, config/tyro-login.php (cores da marca, redirect /dashboard), lang/pt_BR/{auth,passwords,validation}.php. `npm run build` passou (49 módulos · CSS 66,80 kB · JS 270,67 kB). ZIP ~22,8 MB. Não contém .env nem database-export.sql (conforme README). Pronto para extrair direto na raiz do htdocs (site em /, painel em /dashboard, API em /api/v1 relativo — mesmos domínio, sem CORS).

## Histórico de Tarefas

### Tarefa 13 — Criar posts usando os mesmos conteúdos anteriores
- **Status:** ✅ Concluída
- **Descrição:** Criar posts (seção "Conteúdo") alimentada com o conteúdo acumulado nas fases anteriores (pacotes, buffet, espaço, depoimentos, FAQ).
- **Implementado:** `src/data/posts.js` (5 posts: como funciona o Básico; escolha do pacote; buffet que faz a festa; espaço da festa; experiências das famílias) com imagens da internet (Pexels) via helper `PEXELS(id, w)`.
- **Seção:** `src/components/Posts.jsx` renderizando `.posts-grid` / `.post-card` / `.post-card-img` / `.post-card-body` / `.post-card-title` / `.post-card-text`.
- **Direção do cliente:** toda seção será gerenciada pelo painel admin (TyroLabs); agora alimentar com o conteúdo e pode usar imagens da internet.
- **Validação:** `npm run build` OK (47 módulos, CSS 40,91 kB · JS 258,08 kB).

### Tarefa 1 — Análise do PDF CARDÁPIOS.pdf
- **Status:** ✅ Concluída
- **Descrição:** Extração de texto e imagens do PDF para entender o negócio.
- **Resultado:** 5 páginas analisadas. 3 pacotes (Básico, Intermediário, Premium), preços R$ 1.699 a R$ 3.199, capacidade 30-60 convidados, até 4h de festa, 30% entrada + saldo até 5 dias, aceita dinheiro/PIX/cartão.

### Tarefa 2 — Criação da landing em React (Vite + React 19)
- **Status:** ✅ Concluída
- **Descrição:** Scaffold do projeto com estrutura de componentes.
- **Resultado:** Projeto criado em `C:\laragon\www\salao` com Vite, React 19, build passando.

### Tarefa 3 — Design System (tokens, cores, tipografia)
- **Status:** ✅ Concluída
- **Descrição:** Definição de tokens CSS, paleta de cores e tipografia.
- **Resultado:** Cores: teal (#0fa394), gold (#f4b93e), mint (#ddf1e9), Fraunces/Manrope. Animações: blob, shimmer, glow, float.

### Tarefa 4 — Hero com slider de fotos
- **Status:** ✅ Concluída
- **Descrição:** Hero com slider automático de 3 fotos e botões de navegação.

### Tarefa 5 — Seção de Pacotes/Planos em grid
- **Status:** ✅ Concluída
- **Descrição:** Grid 3 colunas (desktop) com cards de pacotes, seletor de convidados, preços dinâmicos.

### Tarefa 6 — Seletor interativo de convidados
- **Status:** ✅ Concluída
- **Descrição:** Seletor 30/40/50/60 que atualiza os preços em tempo real.

### Tarefa 7 — Seção Espaço com features e galeria
- **Status:** ✅ Concluída
- **Descrição:** Lista de features do espaço + galeria de 6 fotos com lightbox.

### Tarefa 8 — Seção Gastronomia com galeria + lightbox
- **Status:** ✅ Concluída
- **Descrição:** Galeria de 6 fotos com lightbox (ESC, clique fora, botão ×).

### Tarefa 9 — Seção Bebidas com galeria
- **Status:** ✅ Concluída
- **Descrição:** Galeria de 6 fotos de bebidas.

### Tarefa 10 — Carrossel de depoimentos
- **Status:** ✅ Concluída
- **Descrição:** Carrossel com auto-play (6s), botões prev/next, dots, pausa no hover.

### Tarefa 11 — Correção de scroll horizontal no carrossel
- **Status:** ✅ Concluída
- **Descrição:** Adicionado `overflow: hidden` no `.carousel` para evitar scrollbar horizontal.

### Tarefa 12 — Seção FAQ com perguntas do PDF
- **Status:** ✅ Concluída
- **Descrição:** 6 perguntas baseadas no PDF (capacidade, duração, pagamento, etc.).

### Tarefa 13 — Seção Contato com WhatsApp
- **Status:** ✅ Concluída
- **Descrição:** Botão WhatsApp direto com mensagem pré-preenchida.

### Tarefa 14 — Seção Detalhes (capacidade, duração, pagamento)
- **Status:** ✅ Concluída
- **Descrição:** 3 cards com ícones SVG (capacidade, duração, pagamento).

### Tarefa 15 — Seção Closing (CTA final)
- **Status:** ✅ Concluída
- **Descrição:** CTA final em fundo dourado.

### Tarefa 16 — Adição de fotos de exemplo
- **Status:** ✅ Concluída
- **Descrição:** 21 imagens placeholder geradas com Pillow (Python) em `public/images/`.
- **Imagens:** espaco-hero (3), espaco (6), gastronomia (6), bebidas (6).

### Tarefa 17 — Remoção do texto "Pacotes para cada festa..." da seção Pacotes
- **Status:** ✅ Concluída
- **Descrição:** Removido o h2 e lead da seção Pacotes conforme solicitado.

### Tarefa 18 — Navegação atualizada (Header + Footer)
- **Status:** ✅ Concluída
- **Descrição:** Header e Footer com links: Início, Espaço, Gastronomia, Bebidas, Planos, Pacotes, Depoimentos, FAQ, Contato.

### Tarefa 19 — Correção de erro Gallery not defined
- **Status:** ✅ Concluída
- **Descrição:** Adicionado import do Gallery no Espaco.jsx.

### Tarefa 20 — Base path do Vite configurado
- **Status:** ✅ Concluída
- **Descrição:** Adicionado `base: "./"` no vite.config.js para corrigir tela branca no preview.

### Tarefa 21 — Servidores validados
- **Status:** ✅ Concluída
- **Descrição:** Dev (5173) e Preview (3000) testados com HTTP 200.

### Tarefa 22 — Remoção da seção "Cardápios"
- **Status:** ✅ Concluída
- **Descrição:** Remover a seção Packages (Cardápios) da landing e os links "Pacotes" do Header e Footer.
- **Resultado:** `App.jsx` sem `<Packages />`; navegação atualizada. Build OK (45 módulos).

### Tarefa 23 — Paleta de cores do PDF aplicada
- **Status:** ✅ Concluída
- **Descrição:** Aplicar as cores extraídas do `CARDÁPIOS.pdf` em todo o site.
- **Resultado:** Verde `#96c630`, roxo `#ab70e4`, rosa `#fd8bbe`, laranja `#e99001`, ciano `#75c4d4`; fundo do site `#d4f0c0` (`--paper`); linha `#b5d89a`.

### Tarefa 24 — Tipografia Fredoka + Nunito
- **Status:** ✅ Concluída
- **Descrição:** Trocar Fraunces/Manrope por Fredoka (display) e Nunito (texto).
- **Resultado:** `index.html` e tokens CSS atualizados.

### Tarefa 25 — Cards de planos com as cores do PDF
- **Status:** ✅ Concluída
- **Descrição:** Básico verde, Intermediário roxo (destaque) e Premium rosa, seguindo o cardápio.
- **Resultado:** `PACKAGES` com `accent`/`bg` por plano; título colorido; badge "Mais escolhido".

### Tarefa 26 — Melhoria do seletor de convidados
- **Status:** ✅ Concluída
- **Descrição:** Botões 30/40/50/60 estavam colados nos cards de planos.
- **Resultado:** Container destacado (fundo translúcido, borda e sombra), label em uppercase e margem inferior de 3rem.

### Tarefa 27 — Borda branca nos cards de planos
- **Status:** ✅ Concluída
- **Descrição:** Reproduzir a borda branca dos cards do cardápio.
- **Resultado:** `border: 3px solid var(--white)` + outline sutil; borda superior de 6px na cor do acento.

### Tarefa 28 — Destaque maior no card Intermediário
- **Status:** ✅ Concluída
- **Descrição:** Aumentar o card do plano Intermediário em relação aos demais.
- **Resultado:** `scale(1.05)`, `z-index: 10`, sombra mais profunda e borda roxa.

### Tarefa 29 — Imagem de hotdogs condizente com o título
- **Status:** ✅ Concluída
- **Descrição:** Trocar a foto do item "Hotdogs feitos na hora" por uma imagem de hotdog.
- **Resultado:** Foto do Unsplash de hotdog com ketchup/mostarda em `GASTRO_PHOTOS`.

### Tarefa 30 — Galeria "Momentos que viram lembrança" (estilo BoomMania)
- **Status:** ✅ Concluída
- **Descrição:** Recriar a seção de galeria do site boommania.com.br com os mesmos efeitos, usando as cores do layout no fundo.
- **Resultado:** Componente `Momentos.jsx` com masonry (destaque span 2), hover com zoom/overlay, lightbox com ‹ › e Esc; CTA "Monte sua festa"; fundo verde da paleta; responsivo 3→2→1 colunas.

### Tarefa 31 — Registro de tarefas no tarefas.md
- **Status:** ✅ Concluída
- **Descrição:** Ler o README e passar a registrar neste arquivo toda tarefa enviada.
- **Resultado:** README lido; regra de registro documentada no topo deste arquivo.

### Tarefa 32 — Galeria "Momentos que viram lembrança" idêntica à BoomMania
- **Status:** ✅ Concluída
- **Descrição:** Analisar o markup/CSS reais da seção de galeria do boommania.com.br e reproduzi-la com os mesmos efeitos e fotos, mantendo as cores de fundo do layout.
- **Resultado:** Mural com quadros polaroid em 3D (posições, rotações, profundidades e cores extraídas do CSS original), balões com cordão, animação de balanço, parallax de scroll (--p) e mouse (--mx/--my), hover com scale 1.05 + lupa, escurecimento por profundidade e lightbox com ‹ › e Esc. 9 fotos originais baixadas para `public/images/momentos/`. Fundo com a paleta do layout (verde `--paper` + glows roxo/laranja). Responsivo (mobile usa posições `--xm/--ym` e oculta os quadros 7–9) e respeita `prefers-reduced-motion`. Build OK (46 módulos).

### Tarefa 33 — Remover texto e botão da galeria "Momentos"
- **Status:** ✅ Concluída
- **Descrição:** Remover o texto "Mais de 15.000 festas em mais de 20 anos. Toque numa foto para ver de perto." e o botão "Monte sua festa" da seção, que ficou muito igual à referência.
- **Resultado:** `Momentos.jsx` mantém apenas o eyebrow "Galeria" e o título "Momentos que viram lembrança"; CSS morto (`.lead` e `.btn` do bloco) removido.

### Tarefa 34 — Seção "Depoimentos — Quem fez festa aqui, recomenda" estilo BoomMania
- **Status:** ✅ Concluída
- **Descrição:** Recriar a seção de depoimentos do boommania.com.br com os mesmos efeitos (carrossel/"roda", avaliação Google, setas e contador), usando as cores do nosso layout.
- **Resultado:** Roda 3D com 6 depoimentos (`--n`, `--passo`, `--raio`, `--giro`) girando em `rotateY` + `translateZ`, cards laterais a 50% de opacidade e clicáveis, distantes ocultos; setas roxas (hover laranja), contador "1 de 6" com `aria-live`, selo "4,6 ★★★★★ no Google", avatares com iniciais nas cores da paleta, setas do teclado (←/→) e swipe horizontal. Fundo lilás derivado de `--purple` via `color-mix`. Depoimentos reais em `src/data/testimonials.js` com textos adaptados (sem menções à marca original). Respeita `prefers-reduced-motion`. Build OK (47 módulos).

### Tarefa 35 — Remover a seção "Bebidas — O brinde da sua festa"
- **Status:** ✅ Concluída
- **Descrição:** Remover a seção Bebidas ("O brinde da sua festa") da landing, incluindo navegação e estilos.
- **Resultado:** `<Bebidas />` removido do `App.jsx` e arquivo `Bebidas.jsx` excluído; links "#bebidas" removidos do Header e Footer; `BEBIDAS_PHOTOS` removido de `src/data/site.js`; bloco `.section-bebidas::before` removido do CSS. Build OK (46 módulos) e bundle sem "O brinde da sua festa" nem "#bebidas".

### Tarefa 36 — Remover a seção "Contato — Vamos marcar a festa?"
- **Status:** ✅ Concluída
- **Descrição:** Remover a seção Contato (título "Vamos marcar a festa?", texto do WhatsApp e botão) da landing.
- **Resultado:** `<Contact />` removido do `App.jsx` e arquivo `Contact.jsx` excluído; links "#contato" removidos do Header e Footer; blocos CSS `.section-contato::before`, `.contact` e `.btn-indigo` (sem uso) removidos. Build OK (45 módulos) e bundle sem "Vamos marcar a festa" e sem "#contato".

### Tarefa 37 — Botão "Chamar no WhatsApp" na seção "Pronto para a festa?"
- **Status:** ✅ Concluída
- **Descrição:** Adicionar o botão "Chamar no WhatsApp" na seção Closing ("Pronto para a festa?"), reaproveitando o número e a mensagem de `CONTACT`.
- **Resultado:** `Closing.jsx` monta `https://wa.me/<número>?text=<mensagem>` com `CONTACT`, botão primário `.btn-whatsapp` (fundo `--ink`, ícone SVG do WhatsApp, `target="_blank"` + `rel="noopener noreferrer"`) e "Ver pacotes" corrigido para `#planos`. CTA do Header também apontava para `#pacotes` (seção inexistente) e foi corrigido para `#planos`.

### Tarefa 38 — Fundo da seção Depoimentos nas cores do layout
- **Status:** ✅ Concluída
- **Descrição:** Ajustar apenas o fundo da seção Depoimentos para a paleta do projeto (estava lilás derivado de `--purple`).
- **Resultado:** `.section-depoimentos` agora usa `color-mix(in srgb, var(--green) 14%, var(--white))` — verde claro da paleta. Cards, roda 3D e demais estilos mantidos.

### Tarefa 39 — Fundo e botões dos Depoimentos mais animados
- **Status:** ✅ Concluída
- **Descrição:** Deixar o fundo da seção Depoimentos e os botões (setas da roda e CTA do WhatsApp) mais animados e bonitos, mantendo a paleta e a acessibilidade.
- **Resultado:** Fundo "aurora": gradiente verde→ciano + 4 blobs desfocados (verde/ciano/rosa/roxo) com animação lenta de 20s, textura de pontos mascarada e `prefers-reduced-motion` respeitado. Setas da roda: gradiente roxo→ciano, anel cônico giratório de 8s, glow, hover com escala 1.1, pulso e ícone deslizando na direção da seta. CTA WhatsApp: gradiente ink, varredura de brilho (shimmer) e ícone com leve rotação no hover. Build OK (45 módulos).

### Tarefa 40 — Fotos coerentes em "Um buffet que faz a festa."
- **Status:** ✅ Concluída
- **Descrição:** Trocar as fotos da seção Gastronomia ("Um buffet que faz a festa.") por imagens de banco que correspondam ao título e ao texto de apoio (frituras, hotdogs, carne na brasa, pipoca e algodão doce).
- **Resultado:** `GASTRO_PHOTOS` em `src/data/site.js` passou a usar o Pexels (helper `pexels(id)` com crop 800×600). Set de 6 fotos com label fiel ao conteúdo real, verificado pelo título da página de cada foto: mesa de buffet (`31970807`), frituras e salgadinhos (`3993187`), hotdogs (`41076387`), carne na brasa (`37017244`), pipoca (`7234390`) e algodão doce (`10477170`). Todas as URLs retornam HTTP 200 (`image/jpeg`). Build OK (45 módulos) e bundle contendo os 6 IDs e os 6 labels.

### Tarefa 41 — Cardápio interativo no modelo da referência (`cardapio.png`)

- **Status:** ✅ Concluída
- **Descrição:** Recriar na seção "Um buffet que faz a festa." o modelo de cardápio da imagem `cardapio.png`: foto circular grande com título display sobreposto, carrossel circular de itens com setas, item ativo em card branco, navegação inferior e painel lateral com abas, nota e ações — sempre com a paleta do projeto.
- **Resultado:**
  - `src/data/site.js`: `GASTRO_PHOTOS` substituído por `CARDAPIO_ITENS` (id, `name`, `short`, `category`, `description`, `tags`, `src`, `accent`, `icon`).
  - `src/components/Cardapio.jsx` (novo): palco com anel cônico animado (verde→ciano→roxo→rosa→laranja) + título em duas linhas; carrossel com trilho de scroll-snap, setas, item ativo em card branco com borda/anel na cor do item; nav inferior de atalhos; painel com abas acessíveis (`role="tablist/tab/tabpanel"`, `aria-selected`, `aria-labelledby`), nota "4,6 ★ no Google", tags e ações (WhatsApp por item + atalho para `#planos`).
  - Acessibilidade: `aria-current` nos itens e atalhos, `aria-live` anunciando o item selecionado, setas ← → no carrossel e nas abas, foco visível global e `prefers-reduced-motion` desativando anel/animações/scroll suave.
  - `src/components/Gastronomia.jsx`: agora delega para `<Cardapio />` (o `Gallery` foi mantido, pois `Espaco.jsx` ainda o usa).
  - `src/index.css`: bloco `.cardapio-*` completo com tokens da paleta; título da 1ª linha com preenchimento `--paper` + contorno `--ink` (efeito adesivo) para ficar legível sobre a foto.
  - Ajustes após revisão por screenshot: largura dos itens reduzida (`clamp(4.8rem, 10.5vw, 6.5rem)`) para caber os 6 no desktop; nav inferior trocada de ícones-soltos por chips com ícone + rótulo (ícones de "frituras" e "pipoca" liam como lixeira); nomes dos pacotes da aba "No pacote" passam a vir de `PACKAGES` (`src/data/packages.js`) em vez de estarem duplicados no componente.
  - Fotos: 6 imagens do Pexels baixadas para `public/images/cardapio/` (`buffet`, `frituras`, `hotdogs`, `carne`, `pipoca`, `algodao` — `.jpg`) e referenciadas por caminho relativo (`./images/cardapio/…`), coerente com `base: "./"` do Vite. Hotlink removido para evitar rate limit/403.
  - Validação: build OK (46 módulos, CSS 39,86 kB, JS 259,61 kB); as 6 imagens respondem HTTP 200 no preview e o bundle não contém mais `images.pexels.com`; teste de interação real no navegador confirmou troca de aba (3 pacotes listados), clique em atalho sincronizando carrossel/painel, ← → no carrossel e nas abas; screenshots em 1440px e 390px revisados.

### Tarefa 42 — Aumentar a foto e deslocar o título do cardápio
- **Status:** ✅ Concluída
- **Descrição:** Aumentar a foto circular do cardápio e mover o título display mais para a direita, sem alterar o resto da seção.
- **Resultado:** `.cardapio-circulo` passou de `clamp(8rem, 36vw, 10rem)` para `clamp(9.5rem, 46vw, 12rem)` no mobile e de `clamp(8.5rem, 18vw, 12rem)` para `clamp(10rem, 20vw, 15rem)` no desktop (192px → 240px em 1440px). Título com `padding-left: clamp(6rem, 13vw, 11rem)` (104px → 176px), mantendo proporção constante com a foto (o título começa a ~65% da largura do círculo e a primeira letra cruza a borda). `min-height` do palco ajustado junto para não colar no lead. Validado em 1440, 1024, 820 e 390px — o título não quebra linha em nenhuma faixa.

### Tarefa 43 — Alinhar a seção de planos ao CARDÁPIOS.pdf e corrigir "No pacote"
- **Status:** ✅ Concluída
- **Descrição:** Conferir item a item se os planos do site correspondem ao `CARDÁPIOS.pdf` e ajustar o cardápio (aba "No pacote") para refletir os mesmos itens.
- **Resultado:**
  - Extração do texto do PDF com `pdftotext` (o arquivo tem 27 MB e excede o limite de leitura direta).
  - **Preços:** conferem exatamente — Básico 1.699/1.899/2.199/2.299; Intermediário 2.199/2.399/2.599/2.799; Premium 2.499/2.699/2.899/3.199.
  - **Erro encontrado:** o Básico listava "Serviço de carne na brasa", mas o PDF diz "Serviço de garçom". Corrigido em `packages.js`; a linha da pipoca foi ajustada para o texto do PDF ("para todos os convidados") e o inflável do Intermediário ganhou a ressalva "(entre as opções do espaço)". Premium e Intermediário estavam corretos (Básico + inflável + 1 monitor / + tobogã + futebol de sabão + 2 monitores).
  - **Carne na brasa não existe no PDF** em nenhum pacote, mas aparecia como "Incluso no Básico" no cardápio, no hero e no FAQ. Por decisão do cliente, removida do site: item excluído de `CARDAPIO_ITENS` (cardápio agora com 5 itens), ícone `brasa` removido, textos do cardápio, do hero e do FAQ atualizados.
  - **Aba "No pacote":** agora é orientada a dados — cada item tem `packages: [ids]` (hoje os 3 pacotes, conforme o PDF) e a aba lista apenas os pacotes que realmente incluem o item, derivados de `PACKAGES`, com fallback "Item servido como adicional, sob consulta" caso a lista fique vazia.
  - **Ajuste de layout:** com 5 itens o trilho do carrossel ficava com um vão vazio à direita no desktop; adicionado `justify-content: safe center` (centraliza quando cabe e mantém o início acessível quando transborda).
  - Build OK (46 módulos, JS 259,72 kB) e busca final sem ocorrências de "carne na brasa" no `src`. Teste de interação no navegador confirmou que a aba "No pacote" segue listando os 3 pacotes e que a navegação do carrossel continua funcionando após a remoção do item.

### Tarefa 44 — Redesenhar a seção "Este é o seu palco." (Espaço)
- **Status:** ✅ Concluída (via Tarefa 47)
- **Descrição:** A seção atual (`palco.png`) está fraca: lista de 5 checks em coluna estreita, muito espaço vazio à direita e uma grade 3×2 de fotos com legenda. Pedido do cliente: "deixar mais bonita, com uma ideia legal".
- **Ideias propostas:**
  1. **Bento grid** no lugar da grade uniforme: um mosaico assimétrico com 1 foto grande (salão) + 2 médias + 3 tiles de recurso (piscina, cama elástica, tobogã) com ícone e rótulo — mesmo vocabulário visual do cardápio.
  2. **Números de destaque** no topo da seção: 30–60 convidados · até 4h · 3 pacotes · 2 monitores, em tipografia display com as cores da paleta.
  3. **Efeito "palco"**: faixa de luz (spotlight) e cortina sutil em `--purple`/`--pink` no fundo, com `prefers-reduced-motion` respeitado.
  4. Trocar os checks por **chips com ícone** (como os atalhos do cardápio), reduzindo a lista a 4 itens escaneáveis.
- **Resultado:** Resolvida pela Tarefa 47, que substituiu a lista + grade pela referência de slider de tela dividida (`pin.it/7jIeHLhB3`, `palco.png`), com 6 atrações navegáveis.

### Tarefa 45 — Fotos coerentes do espaço e remoção de texto interno
- **Status:** ✅ Concluída (via Tarefa 47)
- **Descrição:** Na seção Espaço, 4 dos 6 cards ("Piscina de bolinha", "Cama elástica", "Tobogã" e "Futebol de sabão") usam **a mesma foto de confete**, que não representa nenhum dos brinquedos. Além disso há um texto endereçado ao desenvolvedor visível ao visitante: "Todas as fotos abaixo são do espaço. Use-as como inspiração até a produção das imagens reais."
- **Resultado:** 6 imagens distintas e fiéis a cada legenda em `public/images/espaco/` (5 do Pexels + futebol de sabão do Wikimedia Commons) e nota interna eliminada junto com a reescrita da seção na Tarefa 47.

### Tarefa 46 — Remover o carrossel de fotos do Hero
- **Status:** ✅ Concluída
- **Descrição:** Remover o bloco de fotos do topo (`remover.png`): card 16:9 full-width com contador `03 / 03` e setas de navegação, que ficava abaixo do texto do hero.
- **Resultado:**
  - `Hero.jsx` simplificado: removidos o estado `index`/`paused`, o `useEffect` de autoplay, o contador, as setas e o bloco `.hero-art`; removidos também os imports de `HERO_PHOTOS` e `SmartImage`.
  - `site.js`: export `HERO_PHOTOS` excluído (era usado só pelo Hero).
  - `index.css`: removidos `.hero-art`, `.blob`, `@keyframes blob-drift`, `.hero-photo`, `.hero-photo-img`, `@keyframes photo-fade`, `.hero-photo-counter`, `.hero-photo-nav`, `.hero-photo-btn` e o respectivo `:hover` — CSS caiu de 39,89 kB para 38,35 kB.
  - Hero mantém título, lead e CTAs (a faixa de estatísticas 30–60 · 4h · 3 ainda existia aqui e foi removida na Tarefa 49).
  - Build OK (46 módulos, JS 258,45 kB); busca final sem referências a `HERO_PHOTOS`/`hero-photo`/`blob`; screenshots revisados em 1440px e 390px.

### Tarefa 47 — Slider de tela dividida no Espaço (referência do Pinterest)
- **Status:** ✅ Concluída
- **Descrição:** Substituir a seção "Este é o seu palco." (lista de checks + grade 3×2) por um slider de tela dividida como a referência `https://pin.it/7jIeHLhB3` / `palco.png`: foto de um lado, painel de texto do outro, com fotos que condizem com cada título. Pedido posterior: setas em modo vertical.
- **Resultado:**
  - **Estrutura:** `Espaco.jsx` reescrito como slider — foto à esquerda com crossfade + zoom suave, painel à direita com contador `01/06`, selo do pacote, título, descrição, CTA "Ver pacotes" e navegação. Dots verticais no divisor, setas empilhadas ↑/↓, teclado ←/→ e swipe no mobile.
  - **Fotos:** 6 novas imagens (1200px) em `public/images/espaco/` — `salao`, `piscina`, `cama-elastica`, `inflaveis`, `toboga` (Pexels) e `futebol-sabao` (Wikimedia Commons, autor Ninaras, CC BY 4.0, com crédito visível sobre a foto e link para a origem).
  - **Dados:** `ESPACO_ATRACOES` substitui `ESPACO_PHOTOS`/`ESPACO_FEATURES`; cada atração tem `title`, `description`, `selo` e `accent` da paleta. `Gallery.jsx` deixou de ser usado e a nota interna ("Use-as como inspiração…") foi removida.
  - **Acessibilidade:** `role="group"` + `aria-roledescription="carrossel"`, `aria-current` nos dots, `aria-live="polite"` no texto, `aria-hidden` nos slides inativos e `prefers-reduced-motion` desliga transições/animações.
  - **Validação:** teste headless confirmou troca por dots, setas e teclado, contador, crédito condicional no 6º slide, as 6 imagens carregando com 1200px e zero overflow horizontal; screenshots aprovados em 1440/1024/820/390. Build OK (CSS 42,65 kB · JS 259,63 kB).

### Tarefa 48 — Gastronomia: título ao lado da foto e zoom no hover
- **Status:** ✅ Concluída
- **Descrição:** Na seção Gastronomia, deixar o título mais à direita sem ficar em cima da imagem e fazer a foto aumentar no hover.
- **Resultado:**
  - `.cardapio-titulo` (≥720px) passou de `padding-left: clamp(6rem, 13vw, 11rem)` para `calc(clamp(10rem, 20vw, 15rem) + clamp(1rem, 2vw, 2rem))`, garantindo folga após o círculo, e a fonte foi ajustada para `clamp(1.9rem, 3.6vw, 3.6rem)` para não quebrar linha.
  - `.cardapio-circulo` ganhou `transition: transform 280ms ease` e `scale(1.05)` no hover, restrito a `(hover: hover) and (pointer: fine)` e desativado em `prefers-reduced-motion`.
  - Validado por screenshots em 1440/1024/820/390 — sem sobreposição e mobile inalterado. Build OK (CSS 42,86 kB).

### Tarefa 49 — Remover a faixa de estatísticas do Hero
- **Status:** ✅ Concluída
- **Descrição:** Remover do Hero o bloco "30–60 convidados · 4h de festa · 3 pacotes" (pedido do cliente).
- **Resultado:**
  - `Hero.jsx`: removido o `<dl className="hero-stats">` com os três `<div className="stat">`; o hero termina nos CTAs.
  - `index.css`: removidos `.hero-stats`, `.stat strong` e `.stat span` (CSS 42,48 kB) e o atraso de animação `.hero-copy > *:nth-child(5)`.
  - Sem referências residuais a `hero-stats`/`.stat` no `src`. Screenshots conferidos em 1440px e 390px: espaçamento entre os CTAs e a seção Espaço ficou equilibrado. Build OK (JS 259,24 kB).

### Tarefa 50 — Imagem full width no Hero com o texto sobreposto
- **Status:** ✅ Concluída
- **Descrição:** Adicionar uma imagem de largura total no Hero e colocar o texto (eyebrow, título, lead e CTAs) **em cima da imagem**, no topo da página (pedido do cliente).
- **Resultado:**
  - `Hero.jsx`: a imagem passou a ser fundo full-bleed do Hero (`<div className="hero-media" aria-hidden="true">` com `<img alt="">`, `width`/`height`, `fetchPriority="high"` e `decoding="async"`), e o container com o texto ficou por cima. A imagem é decorativa (o conteúdo está no texto), por isso `alt=""`.
  - `index.css`: `.hero` virou grid com `min-height: clamp(30rem, 74vh, 44rem)`; `.hero-media` absoluto com `object-fit: cover`. Overlay em gradiente (`rgba(11,46,51,…)`) da esquerda para a direita garante contraste sem esconder o salão; no mobile o gradiente vira vertical e a altura passa a ser do conteúdo. Textos em branco, linha do eyebrow em `--green`, palavra "pacote" em `--green` e `text-shadow` sutil.
  - **Foto:** `public/images/hero.jpg` (1600x1067, 238 KB) — Pexels 16935993, do mesmo salão do slider mas **outra tomada** (o slider usa a 16935913), evitando repetição de imagem na mesma página.
  - Build OK (CSS 42,94 kB · JS 259,43 kB). Screenshots revisados em 1440, 1024 e 390px — texto legível sobre a foto, sem overflow horizontal.

### Tarefa 51 — Corrigir CTA "Escolher pacote" dos planos
- **Status:** ✅ Concluída
- **Descrição:** O CTA dos cards de planos apontava para `#reservar`, seção removida na Tarefa 36, gerando link morto.
- **Resultado:** `Plans.jsx` agora monta `https://wa.me/<número>?text=...` a partir de `CONTACT`, com mensagem pré-preenchida incluindo o nome do pacote e o nº de convidados selecionado; link com `target="_blank"` e `rel="noopener noreferrer"`. Build OK (45 módulos · CSS 42,94 kB · JS 259,61 kB). Resta `#reservar` apenas em `Packages.jsx` (código morto, item do backlog).

### Tarefa 52 — Fila de execução contínua (FIFO)
- **Status:** ✅ Concluída
- **Descrição:** Ler o README e passar a registrar toda nova tarefa no `tarefas.md`; nunca interromper a tarefa em andamento e, ao finalizar, assumir automaticamente a próxima da fila.
- **Resultado:** Regra documentada no topo deste arquivo, seção **Fila Atual** criada com os 7 itens executáveis do backlog + 3 bloqueados por dependência do cliente, e protocolo persistido em `AGENTS.md` para valer nas próximas sessões. Ordem de execução: Fila → Backlog, com validação por `npm run build` antes de marcar ✅.

### Tarefa 53 — Remover código morto (Gallery, Details, Packages) e CSS órfão
- **Status:** ✅ Concluída
- **Descrição:** Excluir os componentes não importados e o CSS que só eles usavam.
- **Resultado:**
  - Excluídos `src/components/Gallery.jsx`, `Details.jsx` e `Packages.jsx` (zero imports no `src`).
  - CSS removido: `.packages-grid`, `.package-card` (+ `:hover`, `.featured`, `.featured::before`), `@keyframes shimmer`, `.package-card h3`, `.package-tagline`, `.package-card .btn`, todo o bloco `.gastro-*` e o bloco `.details*`/`.detail-*`.
  - Preservados `.package-badge`, `.package-features`, `.check` e `.package-price*` porque `Plans.jsx` os reutiliza; `.lightbox*` permanece (usado por `Momentos.jsx`).
  - README atualizado (estrutura e pendências). Build OK: 45 módulos (era 46), CSS 39,95 kB (era 42,94 kB), JS 259,61 kB.

### Tarefa 54 — Pasta `admin` com Laravel + Laravel Boost e API de conteúdo
- **Status:** ✅ Concluída
- **Descrição:** Criar `admin/` com Laravel e instalar o Laravel Boost; CRUDs no painel para todo o conteúdo do site e API pública para o front consumir.
- **CRUDs solicitados (painel):**
  1. **Fotos do Espaço** — atrações do slider (`title`, `selo`, `description`, `accent`, crédito/autor, imagem, ordem, ativo).
  2. **Gastronomia** — itens do cardápio (`name`, `short`, `category`, `description`, `tags[]`, `icon`, `accent`, imagem, pacotes que incluem, ordem, ativo).
  3. **Galeria** — fotos do mural (`image`, `label`, posição/rotação/profundidade desktop e mobile, cor, ordem, ativo).
  4. **Planos** — pacotes (`slug`, `name`, `tagline`, `accent`, `bg`, `featured`, preços 30/40/50/60, features[], ordem, ativo).
  5. **Depoimentos** — (`name`, `role`, `text`, `rating`, `source`, ordem, ativo).
  6. **Perguntas frequentes** — (`question`, `answer`, ordem, ativo).
  7. **Configurações** — WhatsApp, e-mail e textos do Hero (key/value).
- **API pública (v1, leitura):** `GET /api/v1/site` (payload agregado), `/attractions`, `/menu`, `/gallery`, `/packages?guests=40`, `/testimonials`, `/faqs` — somente registros ativos, com cache e ETag.
- **Escrita:** só no painel (TyroLabs + Sanctum); a API pública não expõe escrita.
- **Banco:** SQLite em dev; MySQL em produção. Uploads no disco `public`, com conversão para `.webp`.
- **Imagens:** upload no CRUD, validação de mime/tamanho, nomes únicos e remoção do arquivo ao excluir o registro.
- **Resultado:** Laravel 13.46 + Boost + Sanctum + migrations/models/factories/seed concluídos; API v1 criada (`/api/v1/attractions`, `/menu`, `/gallery`, `/packages?guests=`, `/testimonials`, `/faqs`, `/site-settings`); rotas validadas; Pint aplicado; testes passando; CRUDs Tyro configurados em `config/tyro-dashboard.php`.

### Tarefa 55 — Painel administrativo TyroLabs
- **Status:** ✅ Concluída
- **Descrição:** Instalar o painel admin "TyroLabs" no projeto `admin`, conforme solicitado após a Tarefa 54.
- **Pacote confirmado:** `hasinhayder/tyro-dashboard` v1.60.0 (Tyro Labs — https://tyrolabs.dev), com `hasinhayder/tyro` v1.13.0 e `tyro-login` como dependências. Requer PHP ≥ 8.2 e Laravel 12/13.
- **Resultado:** Pacote instalado via git (`--prefer-source`, após falhas de SSL no CDN do GitHub); `tyro:install` concluído (Sanctum, tabelas de mídia/SMTP, `User` com `HasApiTokens` + `HasTyroRoles`, roles/privileges seedados); rotas `dashboard*` publicadas; `config/tyro-dashboard.php` criado com os CRUDs configurados (attractions, menu_items, gallery_photos, packages, package_features, testimonials, faqs, site_settings).

### Tarefa 57 — Remover imagens não referenciadas em `public/images/`
- **Status:** ✅ Concluída
- **Descrição:** Após remoção das seções Bebidas (T35), Gastronomia antiga → Cardápio (T41+), slider Espaço antigo → `espaco/` (T47), Hero sem slider (T50) e exclusão do item "carne na brasa" (T43), limpar os arquivos de imagem órfãos de `public/images/`.
- **Removidos:** `bebidas-1..6.jpg`, `gastronomia-1..6.jpg`, `espaco-1..6.jpg`, `espaco-hero-1..3.jpg`, `cardapio/carne.jpg`.
- **Mantidos:** `hero.jpg`, `espaco/*.jpg` (6), `cardapio/{buffet,frituras,hotdogs,pipoca,algodao}.jpg` (5), `momentos/*.webp` (9).
- **Validação:** `npm run build` OK. Restam apenas imagens referenciadas em `src/data/site.js` e `Hero.jsx`.

### Tarefa 63 — Escrever credenciais do admin no README
- **Status:** ✅ Concluída
- **Descrição:** Criar usuário admin no Laravel (`admin@salao.com` / `admin123456`) e escrever no `README.md`.
- **Implementado:** `App\Models\User::create(...)` (id 1, "Admin Salão"); seção `## Admin — Painel administrativo (Laravel + TyroLabs)` adicionada ao README com URL (`http://localhost:8000/dashboard`) e credenciais.

### Tarefa 62 — Testes unitários dos componentes
- **Status:** ✅ Concluída
- **Descrição:** Instalar e rodar testes unitários com Vitest + Testing Library (jsdom).
- **Implementado:** `vite.config.js` com `test.environment: jsdom`, setup `@testing-library/jest-dom/vitest`; `src/test/setup.js`; `src/components/Plans.test.jsx` (renderiza 3 pacotes + seletor de convidados) e `src/components/Posts.test.jsx` (renderiza posts).
- **Validação:** `npx vitest run` → 2 arquivos / 3 testes passando.

### Tarefa 61 — Implementar formulário de contato
- **Status:** ✅ Concluída
- **Descrição:** Implementar formulário de contato (nome, e-mail, WhatsApp, data, convidados, pacote, mensagem) com validação e envio via WhatsApp.
- **Implementado:** `src/components/Contact.jsx` (form + validação: nome, e-mail, WhatsApp com DDD, data, convidados, pacote, mensagem; erro via `role="alert"`; submit → deep link `wa.me` com resumo) e CSS `.contact*`.
- **Observação:** integração futura com endpoint de API de contato (ainda não existe no backend).
- **Validação:** `npm run build` OK (49 módulos, CSS 41,95 kB · JS 261,41 kB).

### Tarefa 60 — Adicionar SEO (meta tags, Open Graph, sitemap)
- **Status:** ✅ Concluída
- **Descrição:** Adicionar SEO ao `index.html`: description (corrigida — ainda citava "carne na brasa", removida), keywords, author, robots, theme-color, canonical, Open Graph (type/site_name/title/description/url/image/locale) e Twitter card (summary_large_image).
- **Criados:** `public/sitemap.xml` (URL do site) e `public/robots.txt` (Allow + Sitemap).
- **Observação:** domínios/URLs (canonical, og:url, sitemap, robots) usam placeholder `https://salao-festas.com.br/` — ajustar para o domínio real.
- **Validação:** `npm run build` OK (index.html 3,11 kB).

### Tarefa 59 — Remover classes Tailwind mortas no JSX
- **Status:** ✅ Concluída
- **Descrição:** Remover classes utilitárias Tailwind do JSX (não existem no projeto — sem dependência no `package.json`).
- **Implementado:** `src/components/Plans.jsx` limpo (headings, grids, cards, features, badges, preços, CTAs agora usam apenas classes semânticas: `section-head`, `plans-grid`, `plan-card`, `package-*`, `check`, `btn btn-gold`).
- **Validação:** `npm run build` OK. Nenhum outro componente apresentava classes utilitárias.

### Tarefa 58 — Converter slider do Espaço para WebP
- **Status:** ✅ Concluída
- **Descrição:** Converter as imagens do slider (`public/images/espaco/*.jpg`) para `.webp` e reduzir o peso.
- **Implementado:** Conversão via Python/Pillow (`WEBP`, quality=80) dos 6 slides; JPGs removidos; referências em `src/data/site.js` atualizadas para `./images/espaco/*.webp`.
- **Resultado:** `salao.jpg` 208 KB → `salao.webp` 158 KB (e demais slides com redução); slider ~1,08 MB → ~0,69 MB; build OK.

### Tarefa 56 — Integração API Laravel → React (frontend)
- **Status:** ✅ Concluída
- **Descrição:** Consumir os endpoints `/api/v1/*` criados no Tarefa 54 a partir do frontend React em vez dos dados estáticos.
- **Implementado:** `src/lib/api.js` (fetchers), `src/lib/SiteContext.jsx` (provider + mapeamento para os shapes dos componentes), `vite.config.js` com proxy `/api` → `http://127.0.0.1:8000` (configurável via `VITE_API_PROXY_TARGET`), `App.jsx` com `<SiteProvider>`, e componentes (Espaco, Momentos, Plans, Cardapio, Testimonials, Faq, Closing) passaram a consumir o contexto. Build OK.
- **Resolução do problema encontrado na validação:** após restart do `php artisan serve`, o endpoint `/packages` retornou 500 (imports `PackageFeatureResource`/`PackageResource` ausentes no `PackageController`). Corrigido; reteste final: **todos os endpoints `/api/v1/*` retornam 200** (attractions, menu, gallery, packages?guests=30, testimonials, faqs, site-settings). Servidor Laravel no ar em `127.0.0.1:8000`.

### Tarefa 64 — Popular conteúdo no admin (seed) e corrigir imagens `.webp` + galeria
- **Status:** ✅ Concluída
- **Descrição:** Alimentar as seções gerenciadas pelo painel admin via `ContentSeeder` e corrigir inconsistências apontadas no fluxo admin → API → site.
- **Implementado:**
  - `admin/database/seeders/ContentSeeder.php`: paths das atrações corrigidos de `images/espaco/*.jpg` → `images/espaco/*.webp` (conforme conversão para WebP).
  - `admin/database/seeders/ContentSeeder.php`: adicionado seed das 9 fotos da galeria (`GalleryPhoto`) a partir de `public/images/momentos/*.webp`.
  - `admin/database/seeders/ContentSeeder.php`: `package_id` dos features trocado de valores hardcoded (1/2/3) para `$packageBasico->id` / `$packageIntermediario->id` / `$packagePremium->id` (FK constraint).
  - `src/lib/SiteContext.jsx`: `mapGalleryPhoto` agora converte valores numéricos do banco em unidades CSS (`${x}%`, `${l}rem`, `${r}deg`, etc.).
- **Estado:** conteúdo já seedado anteriormente (attractions, menu_items, packages, package_features, testimonials, faqs, site_settings); API retornando com sucesso.
- **Validação:** `php artisan db:seed --class=ContentSeeder` → DONE; `GET /api/v1/gallery` → 200 com 9 fotos; `GET /api/v1/attractions` → 200 com paths `.webp`; `GET /api/v1/packages?guests=30` → 200 com 3 pacotes + features; `npm run build` OK; `npx vitest run` → 3/3 passando.

### Tarefa 67 — Paleta mais infantil (candy)
- **Status:** ✅ Concluída
- **Descrição:** Deixar o site com cores mais alegres para um público de festa infantil, sem espalhar cores fora dos tokens.
- **Implementado:**
  - `src/index.css`: tokens reformulados — verde-limão `#a8dc3c`, violeta `#c08cf5`, rosa `#ff9ec7`, laranja `#ffad2f`, ciano `#5fd0e6`, papel `#e9fbd8`, tinta `#0b2e33` mantida. Tons escuros/claros revisados (`--green-dark`, `--pink-dark`, `--cyan-dark`, `--line`, `--mint`).
  - Todos os `rgba()` que duplicavam a paleta antiga convertidos para `color-mix(in srgb, var(--token) X%, transparent)`; estrelas antes em `#f6b400` passaram a `var(--orange)`.
  - Contraste: `.btn-gold` e `.btn-teal` com texto `--ink` (o branco sobre verde/ciano claro ficava abaixo do WCAG); `.eyebrow` com mistura escura de `--green-dark` + `--ink`.
  - `src/data/packages.js`, `src/components/Plans.test.jsx` e `admin/database/seeders/ContentSeeder.php`: accents/backgrounds dos 3 planos atualizados para os novos tons.
  - `index.html`: favicon trocado do dourado antigo `#F4B93E` para o laranja `#FFAD2F`; `README.md`: paleta e números de build atualizados.
- **Validação:** `npm run build` OK (48 módulos, CSS 51,83 kB · JS 263,50 kB); Pint no seeder passou; screenshots headless em 1440px e 390px conferidos — nova paleta visível no CTA, eyebrow, fundo e selos. ⚠️ O seed só altera o código; o banco já seedado precisa ser atualizado quando a API voltar (Tarefa 68).

### Tarefa 83 — Aumentar a logo no topo
- **Status:** ✅ Concluída
- **Descrição:** Aumentar a logo integrada no topo do site (Header).
- **Implementado:** `.brand-logo` em `src/index.css` passou de `clamp(2.5rem, 5vw, 3.25rem)` para `clamp(3rem, 6vw, 4.25rem)`; `.header-inner` ganhou `min-height: 5.5rem` para acomodar o logo maior. Logo (1200×634) usada no Header com `alt="Espaço Vila Renata"`.
- **Validação:** `npm run build` OK; layout conferido em 1440px e 390px.

### Tarefa 82 — Redesign da seção de Vídeos
- **Status:** ✅ Concluída
- **Descrição:** Cards pretos com iframes em autoplay e clique sem efeito; pedido de design melhor.
- **Implementado:** `Videos.jsx` reescrito — cards com poster (fotos reais do Espaço), botão de play, chip com legenda e modal com `role="dialog"`/`aria-modal`, fechamento por ×, clique fora e Esc, foco inicial no botão de fechar e bloqueio de scroll do body. Iframes agora só no modal (performance). Capas corrigidas em `src/data/videos.js`, `ContentSeeder.php` e banco (`./images/espaco/{salao,piscina,cama-elastica}.webp`) + cache limpo. Cards brancos com borda rosa, hover com elevação e zoom da foto; `.section-videos` com leve degradê ciano. Título central ajustado em telas ≤480px para não cortar.
- **Validação:** `npm run build` OK; API de vídeos devolvendo as 3 capas `.webp`; screenshots em 1440px e 390px com cards e fotos visíveis.

### Tarefa 81 — Fundo da galeria Momentos
- **Status:** ✅ Concluída
- **Descrição:** Melhorar o fundo da seção "Momentos que viram lembrança".
- **Implementado:** `.section-momentos` agora usa cinco manchas suaves nas cores da logo (rosa, ciano, amarelo, roxo e verde) sobre o papel, mais textura de pontinhos discretos em `--ink` via `::before`. Conteúdo elevado com `z-index: 1` para não ficar sob a textura.
- **Validação:** build OK; screenshot da página inteira em 1440px e 390px revisado.

### Tarefa 80 — Fundo multicolorido em "Pronto para a festa"
- **Status:** ✅ Concluída
- **Descrição:** Substituir o verde sólido da seção Closing por um fundo com todas as cores da logo.
- **Implementado:** `.closing` com seis manchas suaves nas cores da logo (rosa, ciano, amarelo, roxo, verde e laranja, todas com baixa opacidade via `color-mix`) sobre o papel `--paper`, mantendo o texto `--ink` legível. Brilho `glow-pulse` e `::before` removidos (design mais limpo e sem movimento).
- **Validação:** build OK; screenshots em 1440px e 390px revisados.

### Tarefa 79 — Logo Espaço Vila Renata
- **Status:** ✅ Concluída
- **Descrição:** Verificar `logo.JPEG`, remover o fundo, colocar no site e alinhar as cores da página à logo.
- **Implementado:** fundo verde chapado removido com Pillow/NumPy (tolerância 18–55 com feather), arte recortada e exportada como `public/images/logo-vila-renata.webp` (1200px, 140 kB, transparência). Logo substituiu a marca textual no Header e no Footer, com `alt="Espaço Vila Renata"` e `drop-shadow` para a palavra branca "Espaço" continuar legível no header claro. Paleta de tokens realinhada às cores extraídas da arte: verde `#70b808`, rosa `#f888c0`, amarelo `#f8e050`, roxo `#b878f0`, ciano `#60d0f0`, laranja `#f89838`, papel `#eef7e5`. Plans, seeder, banco, cache, favicon, título e metatags atualizados.
- **Validação:** `npm run build` OK; Pint passou; `/api/v1/site` devolvendo as novas cores; screenshots em 1440px e 390px com logo no header/rodapé.

### Tarefa 78 — Melhorar o visual do rodapé com as cores do CARDÁPIOS.pdf
- **Status:** ✅ Concluída
- **Descrição:** Melhorar o visual do rodapé do site com as cores do `CARDÁPIOS.pdf`.
- **Implementado:** rodapé redesenhado — faixa de confete (strip) usando as cores do cardápio (verde, rosa, roxo, ciano, laranja, amarelo), três colunas (marca/logo, links de navegação, contato/whatsapp) e botão WhatsApp. Logo (WebP, fundo transparente) integrada no rodapé com `alt="Espaço Vila Renata"`.
- **Validação:** `npm run build` OK; screenshots em 1440px e 390px com rodapé e logo visíveis.

### Tarefa 77 — Git Flow e versionamento do estado atual
- **Status:** ✅ Concluída
- **Descrição:** Adotar Git Flow para todos os commits e versionar o estado atual do projeto (o repositório não tinha nenhum commit e todo o conteúdo estava untracked).
- **Implementado:**
  - Bootstrap em `feature/bootstrap-inicial` → merge fast-forward em `develop` (commit `3411a2b` — `chore: commit inicial do projeto`, 386 arquivos); branch `main` criada como linha de produção a partir do mesmo commit.
  - `.gitignore` ampliado: lixo da raiz (`admim.png`, `cardapio.png`, `check_videos.php`, `composer-setup.php`, `imprimir.png`, `logo.JPEG`, `opencode.json`, `palco.png`, `printcardapio.png`, `remover.png`), scripts de depuração do admin (`admin/check_db.php`, `admin/test_*.php`) e liberação de `admin/.env.example` (antes coberto por `admin/.env.*`).
  - Nenhum segredo versionado: apenas `.env.example` (templates), sem `.env`, logs, chaves ou SQLite.
  - Fluxo adotado daqui em diante: `feature/<slug>` criada a partir de `develop` → merge em `develop` → `release/*` → merge em `main` + tag.
- **Validação:** `git status` limpo; `git log --oneline` com o commit inicial; `npm run build` OK (49 módulos · CSS 58,74 kB · JS 267,20 kB).

### Tarefa 76 — Loading refinado
- **Status:** ✅ Concluída
- **Descrição:** Melhorar o loading da T75: sair da tela centralizada e fazer o carregamento parecer a própria página.
- **Implementado:**
  - `SiteLoading.jsx` reescrito como skeleton com a forma real da página: barra de navegação, bloco do Hero (eyebrow, duas linhas de título, lead, dois botões) e uma seção com 3 cards.
  - Feedback discreto: pílula fixa "Preparando a festa…" com um balão animado na cor `--green`, mantendo `role="status"` / `aria-live` / `aria-busy` e as formas decorativas com `aria-hidden`.
  - `App.jsx`: `<main id="conteudo" className="site-content">` recebe fade-in de 320ms quando os dados chegam, evitando troca abrupta.
  - CSS: `.loading-*` nos tokens da paleta; botões skeleton limitados a `calc(50% - 0.375rem)` e `overflow-x: clip` no loading para não gerar rolagem horizontal; animações desligadas em `prefers-reduced-motion`.
- **Validação:** `npm run build` OK (49 módulos, CSS 54,23 kB · JS 264,90 kB); screenshots em 1440px e 390px revisados — skeleton segue a estrutura da página e a pílula de status fica visível; README atualizado.

### Tarefa 75 — Estado de carregamento da página
- **Status:** ✅ Concluída
- **Descrição:** Substituir o `<main id="conteudo" />` vazio exibido enquanto o payload da API não chega por um loading visual com feedback ao usuário.
- **Implementado:** novo `src/components/SiteLoading.jsx` com três balões nas cores da paleta, título "Preparando a festa", microcopy "Estamos carregando os pacotes, o cardápio e as fotos do salão." e três linhas skeleton. `App.jsx` renderiza o componente enquanto `status !== "ready"`. CSS `.site-loading*` em `src/index.css` reaproveita a animação `skeleton-loading`.
- **Acessibilidade:** `<main role="status" aria-live="polite" aria-busy="true">` anuncia o carregamento; decorações com `aria-hidden`; animação dos balões desligada em `prefers-reduced-motion`.
- **Validação:** `npm run build` OK (49 módulos, CSS 53,02 kB · JS 264,07 kB); captura via CDP em 390px confirmou `docWidth: 390` (sem overflow), container de 350px, texto quebrando em 2 linhas e loading visível; screenshot em 1440px revisado. README atualizado.

### Tarefa 74 — Conteúdo do site não aparecia (requisições canceladas)
- **Status:** ✅ Concluída
- **Descrição:** Usuário reportou que o conteúdo não aparecia. Console mostrava `[SiteProvider] Resultados:` com todos os 8 endpoints `rejected` e cancelamento das requisições em ~4,87s.
- **Causa raiz:** timeout de 5s adicionado na T69 ao `fetch`, somado ao StrictMode do React em dev (provider montado 2× = 16 requisições) e ao `php artisan serve` single-threaded no Windows (~1–4s por endpoint, ~15s no total). As últimas requisições estouravam o timeout e todas viravam `rejected`.
- **Implementado:**
  - `src/lib/api.js`: timeout subido para 20s e mapa de requisições em voo (`emVoo`) para deduplicar chamadas idênticas do StrictMode.
  - **Endpoint agregado** `GET /api/v1/site`: novo `SiteController` (criado via `php artisan make:controller`), rota registrada em `routes/api.php`, cache `api.site` de 1h. Devolve `attractions, gallery, menu, packages, testimonials, faqs, site_settings, videos` no mesmo formato dos endpoints individuais.
  - `SiteContext.jsx` agora faz **uma** requisição (`getSite()`) com `try/catch`, mapeia as listas e segue renderizando com dados vazios se a API falhar.
- **Validação:** `php artisan route:list --path=api` mostra a nova rota; `/api/v1/site` → 200 com 8 chaves (3 pacotes, 3 vídeos, 5 itens de cardápio) em ~5s no primeiro acesso e ~1,9s com cache quente; Pint aplicado (fixer `function_declaration`); `npm run build` OK; screenshot headless em 1440px confirma conteúdo renderizado.

### Tarefa 73 — Paleta "Balões & confete" (skills de design)
- **Status:** ✅ Concluída
- **Descrição:** Refinar a paleta infantil usando `frontend-design`, `ui-ux-design-system` e `frontend-html-css`, com direção visual intencional em vez de troca de hex.
- **Direção aprovada antes de implementar:** conceito enraizado no universo da festa (balões e confete), não um tema “candy” genérico; papel refrigerante + tinta escura; cinco cores de balão; tipografia mantida em Fredoka + Nunito; layout inalterado; nenhuma cor fora dos tokens. Evitados os defaults chamados pela skill (papel creme quente, gradientes decorativos extras, cards idênticos).
- **Implementado:** tokens em `src/index.css` — limão `#9cdb2f`, lilás `#a98cf7`, rosa `#ff6fae`, amarelo `#ffb020`, azul `#3fc3e8`, papel `#f0fce3`, tinta `#0b2e33`; tons derivados revisados. `packages.js`, mock de `Plans.test.jsx`, `ContentSeeder.php`, banco (via `tinker`) e cache da API atualizados; favicon e README sincronizados.
- **Validação:** `npm run build` OK (48 módulos, CSS 51,83 kB · JS 263,79 kB); Pint passou; API devolve as cores novas nos 3 pacotes; screenshots headless em 1440px e 390px revisados — CTA limão, eyebrow lilás, fundo menta.

### Tarefa 72 — Corrigir TypeError no Cardapio com lista vazia
- **Status:** ✅ Concluída
- **Descrição:** `Cannot read properties of undefined (reading 'name')` em `Cardapio.jsx` — regressão da T69, que passou a renderizar a página mesmo com a API fora.
- **Causa:** `whatsappUrl` e `inclusos` acessavam `item` antes da guarda `if (!item)`; além disso, `ativo` podia ficar fora da faixa se a API atualizasse a lista depois da seleção.
- **Implementado:** índice limitado com `Math.min(ativo, TOTAL - 1)`; `inclusos` calculado condicionalmente; guarda `if (!item)` movida para antes de qualquer acesso, com estado amigável ("Nosso cardápio estará disponível em breve.") em vez de tela em branco; `contact?.whatsappNumber ?? "0"` evita `wa.me/undefined`.
- **Validação:** `npm run build` OK; screenshot headless em 1440px com a página inteira renderiza sem overlay de erro; varredura nos demais componentes mostrou que `Espaco.jsx` já possui guarda equivalente.

### Tarefa 71 — Corrigir teste de Posts que renderiza skeleton
- **Status:** ✅ Concluída
- **Descrição:** O teste de Posts falhava porque o componente exibia o skeleton (delay de 100ms) em vez dos posts.
- **Implementado:** `Posts.jsx` simplificado — removidos `PostsSkeleton`, o estado `showContent` e o `setTimeout` de 100ms; o componente renderiza os posts imediatamente (dados locais, sem loading artificial).
- **Validação:** `npx vitest run src/components/Posts.test.jsx --pool=threads --no-file-parallelism` → 1 teste passando.

### Tarefa 70 — Corrigir título da seção Vídeos estourando a largura em 390px
- **Status:** ✅ Concluída
- **Descrição:** O título central da seção Vídeos ("Veja como fica sua festa") estourava a largura em telas ≤390px.
- **Implementado:** `.section-head-center h2` ganhou `overflow-wrap: break-word`; em telas ≤480px o `font-size` cai para `clamp(1.6rem, 7vw, 2rem)`.
- **Validação:** `npm run build` OK; layout conferido em 390px sem overflow horizontal no título.

### Tarefa 68 — Subir API v1 em 8000
- **Status:** ✅ Concluída
- **Descrição:** `php artisan serve` aparentemente não subiu na T66 e `php artisan --version` travava; processo iniciou com atraso e o endpoint `/api/v1/*` responde HTTP 200.
- **Complemento (T67):** registros de `packages` no banco ainda tinham as cores antigas (o seeder usa `create()` e não atualiza existentes). Atualizados os 3 registros via `php artisan tinker` e executado `php artisan cache:clear` — a API passou a devolver `#a8dc3c/#e9fbd8`, `#c08cf5/#f0e0ff` e `#ff9ec7/#ffe6f1`. ⚠️ No Windows/PowerShell, aspas duplas dentro de `--execute` precisam ser escapadas com `\"`.

### Tarefa 69 — Corrigir página em branco quando a API falha
- **Status:** ✅ Concluída
- **Descrição:** Descoberta durante a validação visual da T67: com a API fora, `getVideos()` era await-ed fora do `Promise.allSettled`, o `status` nunca virava `ready` e o `App.jsx` renderizava apenas `<main id="conteudo" />`.
- **Implementado:** `src/lib/SiteContext.jsx` passou a buscar vídeos junto de todos os outros dados no mesmo `Promise.allSettled`; `src/lib/api.js` ganhou `AbortSignal.timeout(5000)` para não travar em requisição pendente.
- **Validação:** build OK; screenshots passaram a mostrar o site (Hero e demais seções) mesmo com a API em 8000 indisponível.

### Tarefa 65 — Auditoria de README.md e tarefas.md
- **Status:** ✅ Concluída
- **Descrição:** Analisar os dois arquivos de documentação e cruzar as afirmações com o estado real do código (`App.jsx`, `package.json`, `src/`, `admin/`).
- **Achados no README:**
  - `Pendências conhecidas` desatualizadas: "Backend/API ainda não existe" (contradiz T54/56/64), "imagens não referenciadas" (T57 removeu), "slider em .jpg" (T58 converteu para .webp).
  - `Seções (ordem em App.jsx)` não confere com o código: falta a seção `Vídeos` (renderizada entre Hero e Espaço) e `Posts` está importada mas nunca renderizada; `Contact.jsx` existe mas não entra no App.
  - `Estrutura do Projeto` omite `Posts.jsx`, `Videos.jsx`, `Contact.jsx`, `src/lib/`, `src/test/`, `src/data/posts.js`, `src/data/videos.js`, `vite.config.js` e os arquivos de SEO.
  - `Validação` com números antigos: README diz CSS ~42,9 kB / JS ~259,6 kB; build real agora dá CSS 51,32 kB / JS 263,56 kB (48 módulos).
  - Credenciais do admin em texto claro (linhas 91-94) — risco se copiado para produção; mover para `.env.example`.
  - Ausência de ADRs para decisões estruturais (`base: "./"`, API-first, WebP, remoção da carne na brasa).
- **Achados no tarefas.md:**
  - ID duplicado: "Tarefa 13" para "Criar posts" e para "Seção Contato com WhatsApp".
  - `Fila Atual` contém 15 itens ✅ e 3 ⏸️, nenhum ⬜ — é histórico, não fila.
  - `Próximas Tarefas (Backlog)` marca como abertos itens já concluídos (SEO T60, formulário T61, testes T62, código morto T53, imagens T57, WebP T58). Restam 3 pendências reais.
  - Bloqueio crítico do menu de CRUDs (README, linha 110) não está registrado na fila.
  - Seção de `Vídeos` (componente, dado, API `/api/v1/videos`, rota `/admin/videos` e CRUD no Tyro) não foi registrada em nenhuma tarefa.
  - `package.json` não tem script `test`; validação de testes só via `npx vitest run`.
- **Validação:** `npm run build` executado via `cmd /c` (o PowerShell bloqueia `npm.ps1` por política de execução) → OK, 48 módulos, CSS 51,32 kB, JS 263,56 kB. Nenhum arquivo de código alterado; apenas esta auditoria registrada.

### Tarefa 85 — Carrossel das vídeos no mobile
- **Status:** ✅ Concluída
- **Descrição:** Na seção Vídeos ("Veja como fica sua festa"), em telas ≤1023px (mobile e tablet), os cards não devem mais empilhar ou ficar lado a lado; o `.videos-grid` passa a ser um carrossel rolável com `scroll-snap`.
- **Implementado:** `src/index.css` — dentro do `@media (max-width: 1023px)` do bloco de Vídeos, `.videos-grid` vira `display: flex` com `overflow-x: auto`, `scroll-snap-type: x mandatory`, gap 1.5rem, padding 0.5rem 0.25rem, `overscroll-behavior-inline: contain` e scrollbar oculta (`scrollbar-width: none` + `::-webkit-scrollbar { display: none }`); `.video-card` ganha `flex: 0 0 auto`, `width: min(85vw, 24rem)` e `scroll-snap-align: start`. A regra de 2 colunas do `.videos-grid` (≥720px) foi removida (ficou morta). `scroll-behavior: smooth` desligado em `prefers-reduced-motion: reduce` (bloco existente atualizado).
- **Validação:** `npm run build` OK (49 módulos · CSS 57,99 kB · JS 266,82 kB).

### Tarefa 86 — Rodapé centralizado no mobile
- **Status:** ✅ Concluída
- **Descrição:** No rodapé, em telas ≤719px, o conteúdo (blocos de marca/navegação/fatos e a linha final) deve ficar centralizado.
- **Implementado:** `src/index.css` — novo `@media (max-width: 719px)` com `.footer-top > * { text-align: center; }` e `.footer-fine { justify-content: center; }`.
- **Validação:** `npm run build` OK (49 módulos · CSS 57,99 kB · JS 266,82 kB).

### Tarefa 87 — Galeria em slide de 3 imagens no tablet/celular
- **Status:** ✅ Concluída
- **Descrição:** Na seção Galeria ("Momentos que viram lembrança"), em telas ≤1023px, a galeria passa a ser um carrossel de slides, cada slide mostrando 3 imagens (polaroids), em vez do layout disperso atual (que escondia fotos 7–9 e posicionava as demais em coordenadas absolutas).
- **Implementado:**
  - `src/components/Momentos.jsx`: fotos agrupadas em blocos de 3 (`SLIDES`); cada bloco renderizado dentro de um wrapper `.mural-slide`. O skeleton também renderiza 2 slides de 3.
  - `src/index.css`: `.mural-slide { display: contents; }` (desktop inalterado); novo `@media (max-width: 1023px)` com `.mural-cena` como carrossel rolável (`display: flex; overflow-x: auto; scroll-snap-type: x mandatory`), `.mural-slide { flex: 0 0 100%; display: flex; gap: 1.5rem; scroll-snap-align: start; }`, e `.lembranca` resetadas (`position: static; left/top: auto; width: auto; flex: 1 1 0; transform: none; translate: none;`), além de `.lembranca:nth-child(n + 7) { display: block; }` (todas as 9 fotos aparecem).
- **Validação:** `npm run build` OK (49 módulos · CSS 58,55 kB · JS 267,02 kB). ⚠️ Screenshots em 1440px/390px não capturados (sem browser no ambiente).

### Tarefa 89 — SEO aprimorado para produção
- **Status:** ✅ Concluída
- **Descrição:** URLs de SEO (canonical, og:url, sitemap, robots, og:image/twitter:image) usam o domínio real `https://espaçovilarenata.com.br/` (antes placeholder); og:image/twitter:image apontam para a imagem local (`/images/hero.jpg`) em vez do hotlink Pexels; `twitter:title`/`twitter:description` alinhados com `og:title`/`og:description`; adicionado `og:image:alt`; credenciais do admin removidas do README e movidas para `.env.example`.
- **Implementado:**
  - `index.html`: canonical e og:url → `https://espaçovilarenata.com.br/`; og:image/twitter:image → `https://espaçovilarenata.com.br/images/hero.jpg`; adicionado `og:image:alt`; `twitter:title` corrigido para "Espaço Vila Renata — Salão de festas".
  - `public/sitemap.xml` e `public/robots.txt`: domínio atualizado.
  - `README.md`: credenciais do admin removidas (substituídas por nota sobre `.env.example`).
  - Criado `.env.example` com `ADMIN_EMAIL`/`ADMIN_PASSWORD`.
- **Validação:** `npm run build` OK (49 módulos · CSS 58,55 kB · JS 267,02 kB).

### Tarefa 90 — Crédito com logo Penseclick na linha final do rodapé
- **Status:** ✅ Concluída
- **Descrição:** Na linha final do rodapé (`.footer-fine`), substituir o texto "Salão com buffet e brinquedos." por um crédito com a logo Penseclick e o texto "Desenvolvido por ...".
- **Implementado:** `public/images/penseclick-fundo-claro.png` movido da raiz para `public/images/`; `src/components/Footer.jsx` — o segundo `<span>` do `.footer-fine` passa a conter "Desenvolvido por" + `<img>` da logo Penseclick (`.footer-fine-logo`); `src/index.css` — novos `.footer-fine-credit` (inline-flex, gap 0.5rem, `align-items: center`), `.footer-fine-logo` (height: 1.5rem, largura automática, `align-self: center`) e `align-items: center` no `.footer-fine`.
- **Resultado:** logo Penseclick exibida no tamanho original (1.5rem), verticalmente centralizada em relação ao texto "Desenvolvido por".
- **Validação:** `npm run build` OK (49 módulos · CSS 58,70 kB · JS 267,15 kB).

### Tarefa 91 — Alinhamento vertical do crédito "Desenvolvido por" com a logo Penseclick
- **Status:** ✅ Concluída
- **Descrição:** O texto "Desenvolvido por" estava alinhado ao topo da logo Penseclick; o texto deve ficar centralizado verticalmente em relação à logo, sem reduzir o tamanho da imagem.
- **Implementado:**
  - `src/components/Footer.jsx`: o texto passou a ser um elemento próprio (`<span className="footer-fine-credit-text">Desenvolvido por</span>`); `alt` da imagem corrigido para "Penseclick".
  - `src/index.css`: `.footer-fine-credit-text { position: relative; top: 5px; }` (deslocamento vertical do texto); logo ampliada para `height: 2rem` com `align-self: center`.
- **Resultado:** logo Penseclick maior (2rem) e texto "Desenvolvido por" deslocado 5px para baixo, alinhado ao centro visual do wordmark (o PNG é um lockup 3132×756 com a lâmpada no topo e o wordmark na metade inferior).
- **Validação:** `npm run build` OK (49 módulos · CSS 58,74 kB · JS 267,20 kB).

### Tarefa 92 — URLs de SEO com o domínio em ASCII (punycode)
- **Status:** ✅ Concluída
- **Descrição:** O domínio `espaçovilarenata.com.br` contém `ç`; URLs absolutas de SEO (canonical, Open Graph, Twitter card, sitemap e robots) devem usar a forma ASCII/punycode `xn--espaovilarenata-hmb.com.br`, que representa o mesmo domínio e é o formato esperado por crawlers e pelo protocolo de sitemap.
- **Implementado:**
  - `index.html`: `canonical`, `og:url`, `og:image` e `twitter:image` → `https://xn--espaovilarenata-hmb.com.br/...`.
  - `public/sitemap.xml` (`<loc>`) e `public/robots.txt` (linha `Sitemap:`) → forma ASCII.
  - `README.md`: seção SEO passa a registrar as duas formas (legível e punycode).
- **Validação:** `npm run build` OK (49 módulos · CSS 58,74 kB · JS 267,20 kB); `dist/index.html`, `dist/sitemap.xml` e `dist/robots.txt` com as URLs ASCII.

### Tarefa 93 — Favicon com a logo Espaço Vila Renata
- **Status:** ✅ Concluída
- **Descrição:** Substituir o favicon genérico (SVG inline de um rosto laranja) pela logo real "Espaço Vila Renata".
- **Implementado:**
  - `scripts/gerar-favicon.py`: script (Pillow) que recorta a logo `public/images/logo-vila-renata.webp` no seu conteúdo real (alpha bbox) e a compõe sobre o fundo da paleta `#0B2E33` em quadrados de 16/32/48/180/192/512 px — a logo é um lockup largo (1195×630) e ficaria ilegível se fosse apenas redimensionada dentro de um quadrado transparente.
  - Gerados `public/favicon.ico` (multi-tamanho), `public/favicon-32.png`, `public/favicon-192.png`, `public/favicon-512.png` e `public/apple-touch-icon.png` (opaco, para iOS).
  - `index.html`: links de ícone substituídos por `./favicon.ico` (`sizes="any"`), PNG 32/192 e `apple-touch-icon` 180 (caminhos relativos, compatíveis com `base: "./"`).
- **Validação:** `npm run build` OK (49 módulos · CSS 58,74 kB · JS 267,20 kB); `dist/` com os 5 ícones; dev server responde `200` (`image/x-icon`, 6.058 bytes) em `/favicon.ico` e `200` (`image/png`) em `/favicon-32.png`.

### Tarefa 94 — Colocar o site no ar
- **Status:** ⏸️ Bloqueada (etapa local concluída; deploy público pendente de infraestrutura)
- **Descrição:** Solicitação do cliente: "coloque meu site no ar".
- **Diagnóstico:** nenhum servidor estava ouvindo nas portas 3000/5173/8000; o repositório não tem remote Git nem configuração de deploy (Vercel/Netlify/Docker/CI) e o domínio em punycode (`xn--espaovilarenata-hmb.com.br`) não resolve no DNS — não há destino de produção nem credenciais configurados.
- **Implementado:** branch `feature/colocar-site-no-ar`; `npm run build` OK (49 módulos · CSS 58,74 kB · JS 267,20 kB); preview de produção (`vite preview`) em `0.0.0.0:3000` validado por HTTP 200 (título "Espaço Vila Renata — Salão de festas"). A API Laravel (`php artisan serve`) em `127.0.0.1:8000` também responde HTTP 200 em `/api/v1/site` — a partida é só lenta neste ambiente (30s na 1ª requisição fria, ~3s com cache; `php artisan --version` levou >30s, mesmo sintoma da Tarefa 68) e via proxy do preview na 3000 responde 200 (~3s).
- **Bloqueio:** para publicar em produção é preciso definir o provedor de hospedagem, fornecer credenciais/DNS apontado para o domínio — sem isso o deploy público não pode ser executado (item 12 da fila segue ⏸️).

### Tarefa 95 — Mudar o verde do rodapé para algo que combine
- **Status:** ✅ Concluída
- **Descrição:** Trocar o verde escuro do rodapé (`.site-footer` em `--ink` `#0b2e33`) por uma cor que combine com o restante da página.
- **Implementado:** `src/index.css` (bloco do rodapé) — fundo `--ink` → `--paper` (claro, mesma família do fundo multicolor claro da seção Closing logo acima; a faixa `.footer-confete` continua separando as seções); texto para `--ink-soft` (7,62:1 sobre o papel); títulos das colunas e hover/foco dos links para `--purple-dark` (4,60:1), substituindo `--catalog-cyan`/`--catalog-pink` (legibilidade baixa sobre fundo claro); botão de WhatsApp de `--catalog-green` para `--ink` com texto `--paper` (13,13:1, verde mantido só na sombra); `.footer-fine` com borda em `color-mix(--ink 16%)`. Nenhuma cor nova fora dos tokens; a logo Penseclick "fundo-claro" passa a ficar sobre fundo claro.
- **Validação:** `npm run build` OK (49 módulos · CSS 58,77 kB · JS 267,20 kB); `.site-footer{background:var(--paper)}` presente no CSS do `dist/`; preview na 3000 continua HTTP 200. ⚠️ Screenshots não capturados (sem browser no ambiente) — conferir visualmente em 1440px/390px.

### Tarefa 96 — Rodapé roxo escuro (revisão da Tarefa 95)
- **Status:** ✅ Concluída
- **Descrição:** Cliente não gostou do fundo claro (`--paper`) da Tarefa 95 e pediu outra direção de cor para o rodapé.
- **Implementado:** `src/index.css` (bloco do rodapé) — fundo para roxo escuro derivado dos tokens: `color-mix(in srgb, var(--purple-dark) 75%, var(--ink))` (mais escuro que `--purple-dark` puro para garantir AA); texto `--white`; títulos das colunas e hover/foco dos links em `--yellow`; fatos em `--paper`; botão de WhatsApp em `--yellow` com texto `--ink` e sombra `--ink`; mancha `::before` verde trocada por ciano (`--catalog-cyan`), mantido o rosa; borda da linha final em `color-mix(--white 22%)`. Contrastes medidos sobre o roxo: branco 6,75:1, papel 6,13:1, amarelo 5,07:1 (AA) e tinta sobre o botão amarelo 10,85:1. Nenhuma cor nova fora dos tokens.
- **Validação:** `npm run build` OK (49 módulos · CSS 58,76 kB · JS 267,20 kB); fundo roxo presente no CSS do `dist/`; preview na 3000 HTTP 200. ⚠️ Screenshots não capturados (sem browser no ambiente) — conferir em http://localhost:3000 (Ctrl+F5).

### Tarefa 97 — Cores das seções: sistema calmo e ritmado
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "melhore as cores das seções, não estou gostando" (direção por conta do agente).
- **Diagnóstico:** cada seção tinha um efeito próprio e incompatível — Vídeos com degradê ciano, Momentos com 5 manchas fortes (14–26%), Depoimentos com "aurora" animada (manchas a 45–60%), Closing com 6 manchas em intensidades distintas (12–18%) e Espaço/Planos/FAQ em papel puro. Resultado: patchwork sem ritmo.
- **Sistema adotado:** `--paper` como base única; no máximo manchas suaves padronizadas por seção (≈10–12%); única variação de fundo é um toque de `--mint` em Espaço e Depoimentos (alternância sutil); Closing multicolorido padronizado em 12% como clímax festivo antes do rodapé roxo (T96, aprovado).
- **Implementado:** `src/index.css` — `.section-videos`: degradê → `var(--paper)`; `.section-espaco`: `color-mix(--mint 65%, --paper)`; `.section-momentos`: 5 manchas (14–26%) → 3 manchas (rosa 12%, ciano 10%, amarelo 10%); `.section-depoimentos`: degradê verde/ciano → `color-mix(--mint 70%, --paper)` → `--paper`, manchas da aurora reduzidas (45–60% → 16–22%, opacidade 0,55 → 0,32), animação `depoimentos-aurora` removida (regra + `@keyframes`); `.closing`: seis manchas padronizadas em 12%. Espaço/Gastronomia (`::before` a 10–12%) já seguiam o padrão e foram mantidos. Contraste preservado: todos os fundos claros mantêm texto `--ink`/`--ink-soft` (AA).
- **Validação:** `npm run build` OK (49 módulos · CSS 58,23 kB · JS 267,20 kB); zero referências a `aurora` no CSS; novas regras presentes no `dist/`; preview na 3000 HTTP 200. ⚠️ Screenshots não capturados (sem browser no ambiente) — conferir em http://localhost:3000 com Ctrl+F5.

### Tarefa 98 — Faixas pastel visíveis nas seções (revisão da Tarefa 97)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "não mudou nada" — as trocas da T97 (menta `#e9f5df` vs papel `#eef7e5`, degradês a 10–12%) ficaram imperceptíveis na tela.
- **Implementado:** `src/index.css` — faixas pastel sólidos derivados dos tokens, um por seção: Vídeos `color-mix(--cyan 18%, --white)`, Espaço `color-mix(--green 16%, --white)` (substitui o menta 65%), Gastronomia `color-mix(--orange 14%, --white)` (nova), Momentos base `color-mix(--pink 16%, --white)` sob as manchas suaves da T97, Depoimentos degradê lilás `color-mix(--purple 18% → 10%, --white)`. Ritmo: ciano → verde → laranja → rosa → papel (Planos) → lilás → papel (FAQ) → Closing multicolorido → rodapé roxo escuro (T96). Todos os fundos claros contrastam com o texto `--ink` (AA folgado).
- **Validação:** `npm run build` OK (49 módulos · CSS 58,40 kB · JS 267,20 kB); as 5 novas cores presentes no CSS do `dist/`; preview na 3000 HTTP 200. ⚠️ Conferir com Ctrl+F5 em http://localhost:3000 — se ainda parecer igual, é cache do navegador, não o CSS.

### Tarefa 99 — Cada dobra com cor diferente
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "cada dobra com cor diferente" — nenhuma seção deve repetir o papel de fundo (Planos e FAQ estavam em `--paper`).
- **Implementado:** `Plans.jsx`/`Faq.jsx` ganharam as classes `section-planos`/`section-faq` (nas versões skeleton e final); `src/index.css` — Planos em amarelo pastel `color-mix(--yellow 22%, --white)` e FAQ em verde pastel claro `color-mix(--green 10%, --white)` (a regra `.section-faq::before`, antes morta, passa a valer). Sequência final de dobras: Hero (foto) → Vídeos ciano → Espaço verde → Gastronomia laranja → Momentos rosa → Planos amarelo → Depoimentos lilás → FAQ verde-claro → Closing multicolorido → Rodapé roxo escuro. Nenhuma cor nova fora dos tokens; textos `--ink`/`--ink-soft` seguem AA sobre os fundos claros.
- **Validação:** `npm run build` OK (49 módulos · CSS 58,55 kB · JS 267,26 kB); as duas cores novas presentes no CSS do `dist/`; preview na 3000 HTTP 200. ⚠️ Conferir com Ctrl+F5 em http://localhost:3000.

### Tarefa 100 — Distinguir Galeria (Momentos) de Gastronomia
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "dobra da galeria e gastronomia são as mesmas" — as duas seções adjacentes liam como a mesma cor quente (Gastronomia laranja 14% × Momentos rosa 16%).
- **Implementado:** `src/index.css` (`.section-momentos`) — base rosa `color-mix(--pink 16%, --white)` → ciano `color-mix(--cyan 18%, --white)`; a mancha superior direita, que era ciano e sumiria sobre a nova base, virou `--purple` 10%. Gastronomia mantida em laranja 14% (cor quente combina com comida). Sequência ao redor: Espaço verde → Gastronomia laranja → Momentos ciano → Planos amarelo — nenhuma dobra vizinha parecida.
- **Validação:** `npm run build` OK (49 módulos · CSS 58,55 kB · JS 267,26 kB); preview na 3000 HTTP 200. ⚠️ Conferir com Ctrl+F5 em http://localhost:3000.

### Tarefa 101 — Cores da seção Perguntas frequentes
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "melhorar as cores da seção Perguntas frequentes".
- **Diagnóstico:** fundo verde 10% quase branco e perguntas separadas apenas por bordas `--line` muito claras — seção lavada, sem superfície nem cor interativa.
- **Implementado:** `src/index.css` — fundo da FAQ para laranja pastel `color-mix(--orange 18%, --white)` (distinto do lilás de Depoimentos acima; mancha `::before` acompanha em `--orange` 10%); perguntas viraram cards brancos (`.faq-list` em grid com `gap: 1rem`, `details` com borda laranja 40%, raio do token e sombra dura laranja+tinta; `[open]` com borda mais escura); hover/foco do `summary` em `color-mix(--orange 55%, --ink)` = 4,96:1 sobre branco (AA). Skeleton mantido (regra própria de cards brancos prevalece).
- **Validação:** `npm run build` OK (49 módulos · CSS 58,93 kB · JS 267,26 kB). ⚠️ Conferir com Ctrl+F5 em http://localhost:3000.

### Tarefa 102 — Cores da seção Vídeos
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "melhorar as cores da seção Vídeos" (pedido seguinte ao da FAQ, executado em fila FIFO como Tarefa 102).
- **Diagnóstico:** cards com borda rosa 45% sobre fundo ciano (clash pastel), sombra cinza genérica, etiqueta da foto em branco 90% e fundo ciano 18% idêntico ao da Galeria (Momentos, T100).
- **Implementado:** `src/index.css` (bloco Vídeos) — fundo para azul-ciano mais profundo `color-mix(--cyan-dark 22%, --white)` (distinto do ciano 18% da Galeria); eyebrow para `color-mix(--purple-dark 75%, --ink)` = 5,45:1 sobre o novo fundo (AA; o `--purple-dark` puro cairia para ~4:1); borda dos cards para `--cyan-dark` 40% e sombras tingidas de `--cyan-dark` (55% normal, 70% no hover), na mesma família do fundo; etiqueta da capa para fundo `--ink` com texto `--paper`. Botão de play rosa mantido como único acento quente (tinta sobre rosa = 6,56:1).
- **Validação:** `npm run build` OK (49 módulos · CSS 59,03 kB · JS 267,26 kB); novas cores presentes no `dist/`; preview na 3000 HTTP 200. ⚠️ Conferir com Ctrl+F5 em http://localhost:3000.

### Tarefa 103 — Logo Penseclick maior no rodapé
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "deixe a logo da penseclick maior".
- **Implementado:** `src/index.css` — `.footer-fine-logo` de `height: 2rem` para `3rem` (+50%); `.footer-fine-credit-text` de `top: 5px` para `8px` na mesma proporção, mantendo o texto "Desenvolvido por" alinhado ao centro visual do wordmark (a lâmpada do lockup fica acima dele).
- **Validação:** `npm run build` OK (49 módulos · CSS 59,03 kB · JS 267,26 kB); `height:3rem` presente no CSS do `dist/`; preview na 3000 HTTP 200. ⚠️ Conferir com Ctrl+F5 em http://localhost:3000.

### Tarefa 104 — Clique na logo Penseclick abre conversa no (51) 98100-3900
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "quando clicar na logo penseclick abra uma conversa no número 51 98100-3900".
- **Implementado:** `src/components/Footer.jsx` — a logo Penseclick (antes só `<img>`) virou link `<a class="footer-fine-link">` para `https://wa.me/5551981003900` (55 + DDD 51 + 981003900) com mensagem pré-preenchida ("Vim pelo site do Espaço Vila Renata…"), `target="_blank"` + `rel="noopener noreferrer"` e `aria-label="Falar com a Penseclick no WhatsApp"` (imagem com `alt=""` dentro do link). `src/index.css` — `.footer-fine-link` inline-flex com hover de opacidade e transição desligada em `prefers-reduced-motion`; foco visível global já cobre o link.
- **Validação:** `npm run build` OK (49 módulos · CSS 59,18 kB · JS 267,55 kB); número presente no bundle JS do `dist/`; preview na 3000 HTTP 200. ⚠️ Testar o clique com Ctrl+F5 em http://localhost:3000.

### Tarefa 105 — Design da FAQ melhorado
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "deixe o design em faq melhor".
- **Implementado:** `src/index.css` + `src/components/Faq.jsx` — no desktop (≥1024px) a seção vira duas colunas: título/subtítulo fixos à esquerda (`position: sticky; top: 7.5rem`, abaixo do header sticky) e lista de perguntas à direita ocupando a largura da coluna; no mobile mantém uma coluna. Cada pergunta ganhou indicador circular **+/×** (`summary::after`, fora do skeleton) que gira 45° ao abrir, com fundo laranja mais forte; card aberto ganha fundo `color-mix(--orange 8%, --white)` além da borda escurecida da T101; transições desligadas em `prefers-reduced-motion`. Primeiro item da lista abre por padrão (`open={index === 0}`) para revelar o formato de resposta de imediato.
- **Validação:** `npm run build` OK (49 módulos · CSS 60,25 kB · JS 267,57 kB); grid de duas colunas e rotação 45° presentes no CSS do `dist/`, lógica do primeiro item aberto no JS; preview na 3000 HTTP 200. ⚠️ Screenshots não capturados (sem browser no ambiente) — conferir em http://localhost:3000 com Ctrl+F5, incluindo 390px.

### Tarefa 106 — Nova foto do hero (banco gratuito)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "trocar a imagem do hero procure alguma que combine em sites de imagens free".
- **Processo:** candidatas do Pexels baixadas e **avaliadas visualmente** (8 no total). Rejeitadas: mesa infantil em casa (7328590, cara de residência), festa adulta com balões "FELIZ CUMPLE" (30682912, público errado), chão de balões pós-festa (5716283), decoração "Helena 1 ano" (7548036, personalizada), tema carrinhos "BEEP BEEP 2 anos" (32370567, temática específica), mesa de doces com bolo "5" (16220888, sem salão), salão de casamento roxo (14646741, adulto/formal) e família posando com bebês (35445910, rostos em destaque).
- **Escolhida:** **Pexels 12689074** (Vidal Balielo Jr., licença gratuita) — buffet infantil brasileiro real: mesas redondas, parquinho/escalada à direita, parede de escalada e lanternas de papel. O painel decorativo à esquerda fica sob o texto + degradê escuro do hero, e o foco vira o salão/brinquedo.
- **Implementado:** `public/images/hero.jpg` substituída (1920×1280, 372 KB, via CDN do Pexels em `w=1920`); `Hero.jsx` com `width`/`height` atualizados para 1920×1280; `README.md` (seção Fotos) com a nova fonte/atribuição. Como o `og:image` aponta para `images/hero.jpg`, o compartilhamento social usa a foto nova automaticamente.
- **Validação:** `npm run build` OK (49 módulos · CSS 60,25 kB · JS 267,57 kB); `GET /images/hero.jpg` no preview → 200 `image/jpeg` (372.282 bytes); preview na 3000 HTTP 200. ⚠️ Conferir com Ctrl+F5 em http://localhost:3000 (1440px e 390px).

### Tarefa 107 — Cor do header: roxo escuro
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "mude a cor do header".
- **Implementado:** `src/index.css` (bloco Header) — fundo de `rgba(245,248,246,0.88)` claro para roxo escuro `color-mix(--purple-dark 75%, --ink)` (mesma derivação do rodapé aprovado na T96 — moldura escura no topo e na base); links da nav para `--paper` (6,13:1) com hover `--yellow` (5,07:1); borda ao rolar e divisória do menu mobile para branco 25%; removido o `drop-shadow` da logo (a palavra branca "Espaço" lê sobre fundo escuro) e o desfoque de fundo (invisível sobre cor sólida). CTA verde `.btn-gold` e botão de menu brancos mantidos como acentos. Menu mobile herda o fundo roxo.
- **Validação:** `npm run build` OK (49 módulos · CSS 60,31 kB · JS 267,57 kB); regras novas no `dist/`; preview na 3000 HTTP 200. ⚠️ Conferir com Ctrl+F5 em http://localhost:3000.

### Tarefa 108 — Layout mobile da Gastronomia (Cardápio)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "em Gastronomia fica legal no PC mas no mobile temos que melhorar o layout se você tiver alguma ideia caso fique ruim a gente desfaz".
- **Ideia aplicada (só CSS, um bloco `@media (max-width: 719px)` — desfazer = apagar o bloco):** ordem mobile reordenada via `display: contents` + `order` (eyebrow → palco → lead → carrossel → **painel de detalhes** → links finais), de modo que quem escolhe o item vê descrição/abas logo em seguida, sem rolar pelos atalhos duplicados; chips de categoria e setas do carrossel ocultos no mobile (o carrossel já navega por toque/swipe e os itens são botões); trilho com início à esquerda e máscara de desvanecimento na direita como dica de arrasto; palco mais compacto (círculo `clamp(7.5rem, 40vw, 9.5rem)`, título menor); ações do painel viram botões rotulados em duas colunas ("WhatsApp" / "Ver pacotes" via `::after`, nomes acessíveis já existiam nos `aria-label`). Desktop (≥720px) intocado.
- **Validação:** `npm run build` OK (49 módulos · CSS 61,24 kB · JS 267,57 kB); bloco mobile presente no `dist/`; preview na 3000 HTTP 200. ⚠️ Sem screenshot neste ambiente — validar em 390px com Ctrl+F5 em http://localhost:3000; se não gostar, reverter é apagar o bloco da T108.

### Tarefa 109 — Seção Vídeos mais bonita
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "em videos tem como deixar mais bonito?"
- **Implementado:** `src/index.css` (bloco Vídeos) — cards sem moldura: capa ocupa a largura total do card (`overflow: hidden`, `border-radius: 0` no placeholder) e o texto vai para área interna com respiro (`padding: 1rem 1.15rem 1.25rem`); sombra difusa trocada pela sombra dura padrão do site (`0 6px 0` em `--cyan-dark`+`--ink`, cresce no hover junto com o levantamento); botão de play ganhou anel branco translúcido e **não pulsa mais sem parar** — agora escala 1.12 no hover/foco do card (`@keyframes pulse` removido); fundo da seção ganhou dois brilhos suaves (rosa 14%, amarelo 12%) sobre o azul-ciano da T102. Transições/transformações desligadas em `prefers-reduced-motion`.
- **Validação:** `npm run build` OK (49 módulos · CSS 61,50 kB · JS 267,57 kB); card com capa cheia presente no CSS do `dist/` e zero ocorrências de `pulse`; preview na 3000 HTTP 200. ⚠️ Conferir com Ctrl+F5 em http://localhost:3000.

### Tarefa 110 — Página não rola mais ao abrir o vídeo
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "quando clica pra ver o video está rolando a página".
- **Causas:** (1) o botão fechar do modal tinha `autoFocus` — o foco ocorria no commit, antes do efeito travar o scroll, e sem `preventScroll` o navegador rolava a página até o elemento focado; (2) o cadeado de scroll era só no `body` e o backdrop não continha o gesto, então roda/toque sobre o modal encadeava a rolagem para a página atrás.
- **Implementado:** `src/components/Videos.jsx` — `autoFocus` removido; foco no fechar via `ref` com `focus({ preventScroll: true })` dentro do efeito que abre o modal; trava de scroll aplicada a `html` **e** `body` (restaurando os valores anteriores ao fechar). `src/index.css` — `.video-modal` com `overscroll-behavior: contain` e `touch-action: none`.
- **Validação:** `npm run build` OK (49 módulos · CSS 61,54 kB · JS 267,77 kB); `preventScroll` e `overscroll-behavior:contain` presentes no `dist/`; preview na 3000 HTTP 200. ⚠️ Sem browser p/ testar o clique neste ambiente — validar em http://localhost:3000 (Ctrl+F5), desktop e mobile.

### Tarefa 111 — Modal do vídeo volta a abrir
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "agora não abre o modal" (após a T110).
- **Diagnóstico:** sem browser neste ambiente para reproduzir; hipóteses sobre o código da T110: (1) `focus({ preventScroll: true })` pode lançar erro em navegadores sem suporte à opção — e, como era chamado **antes** do `return` do cleanup no efeito, a exceção derrubava a árvore e impedia qualquer abertura; (2) `touch-action: none` no backdrop podia interferir no reconhecimento do toque/clique; (3) a área clicável era só a capa — clique no título/texto do card nunca abriu.
- **Implementado:** `src/components/Videos.jsx` — foco no botão fechar protegido com `try/catch` (fallback para `focus()` simples); card inteiro clicável (`onClick` no `<article>` além do botão da capa, idempotente). `src/index.css` — removido `touch-action: none` do `.video-modal` (mantido `overscroll-behavior: contain` e a trava `html`+`body` da T110) e `cursor: pointer` no `.video-card`.
- **Validação:** `npm run build` OK (49 módulos · CSS 61,54 kB · JS 267,82 kB); `preventScroll` presente e `touch-action:none` ausente no `dist/`; preview na 3000 HTTP 200. ⚠️ Requer teste manual do cliente (desktop e mobile, capa e título) — sem browser no ambiente não foi possível reproduzir o clique.

### Tarefa 112 — Modal do vídeo estava fora da tela (causa raiz)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "ao clicar no video ainda não abre o modal" (persistia após T110/T111).
- **Reprodução:** Chrome headless real via CDP (clique de mouse nas coordenadas do botão): o modal **abria no DOM, mas renderizava com 7.299px de altura a 2.808px do topo** — invisível. Era esse deslocamento que o `autoFocus` antigo perseguia rolando a página (sintoma da T110).
- **Causa raiz:** `.site-content { animation: site-content-in 320ms ease both }` — o preenchimento `both` retém `transform: translateY(0)` do último keyframe para sempre; transform (≠ none) em ancestral cria **containing block** para descendentes `position: fixed`, então o `inset: 0` do `.video-modal` passou a valer sobre o `<main>` inteiro em vez da viewport. Bug latente desde a animação de entrada da T76.
- **Implementado:** `src/index.css` — `.site-content` com `animation: site-content-in 320ms ease backwards` (a animação de entrada continua; só não retém o transform depois que termina), com comentário explicando o porquê.
- **Validação:** `npm run build` OK (49 módulos · CSS 61,55 kB · JS 267,82 kB); **teste com clique real via Chrome headless/CDP**: modal em `0,0 / 1440×900`, conteúdo centrado em `(320, 245)`, `scrollY` inalterado ao abrir, foco no botão fechar, screenshot confirmando o modal visível sobre a seção. ⚠️ Conferir com Ctrl+F5 no navegador do cliente.

### Tarefa 113 — Dev local no ar (Vite 5173 + Laravel 8000)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "coloque o dev no ar" — esclarecido em sessão: **só dev local ligado** (sem push para o GitHub, sem deploy público).
- **Diagnóstico:** portas 5173/3000/8000 sem listener; `npm` via PowerShell bloqueado pela Execution Policy (`npm.ps1` não assinado) — contornado com `npm.cmd`.
- **Implementado:** branch `feature/colocar-dev-no-ar` a partir de `develop`; Vite (`npm.cmd run dev`) na 5173; Laravel inicialmente via `php artisan serve`, que **nesta sessão não-interativa fica pendurado sem spawnar o `php -S`** (processo vivo, porta muda, sem output — sintoma de TTY/InputStream) e deixou listeners órfãos conflitantes na 8000. Solução: matar os processos travados/órfãos e subir o servidor embutido diretamente, como o `ServeCommand` faz — `php -S 127.0.0.1:8000 -t . <vendor>/resources/server.php` com cwd em `admin/public` (o `server.php` usa `getcwd()` como raiz pública; rodar de `admin/` devolve warning de PHP com HTTP 200 — falso positivo pego na validação de conteúdo).
- **Validação:** `npm run build` OK (49 módulos · CSS 61,55 kB · JS 267,82 kB); `GET http://localhost:5173` → 200 (título "Espaço Vila Renata — Salão de festas"); `GET /api/v1/site` → 200 `application/json` (13.384 bytes, atrações/pacotes reais); `GET /api/v1/packages?guests=30` → 200 JSON; `GET /dashboard` → 200 HTML (42.371 bytes). Um único listener na 8000 após a limpeza.

### Tarefa 114 — Vídeo de fundo no hero
- **Status:** ✅ Concluída
- **Descrição:** Cliente: colocar o `WhatsApp Video 2026-12-14 at 20.15.12.mp4` de fundo no hero, no lugar da foto — "um vídeo passando de fundo, bem bonito, com algum background transparente por cima".
- **Arquivo:** 3,93 MB, 19,5s, retrato 576×1024 (rotação aplicada pelo browser), 30fps — câmera passeando pela festa (mesas de pipoca/fritas → bebê e crianças → piquenique com inflável). Sem ffmpeg no ambiente, o original foi copiado para `public/videos/hero.mp4` (a cópia solta na raiz foi removida; o original segue em Downloads) e o poster foi extraído do próprio vídeo (frame de 8s via Chrome headless → `public/images/hero-poster.jpg`, 576×1024, 108 KB).
- **Implementado:** branch `feature/hero-video-fundo`. `Hero.jsx`: `<video>` mudo, em loop, `playsinline`, `autoPlay`, `disablePictureInPicture`, `poster` do frame real, sobre a foto atual (fallback sem JS/reduced-motion); `useEffect` desliga o vídeo em `prefers-reduced-motion` e o `IntersectionObserver` pausa quando o hero sai da tela. `index.css`: `.hero-video` em `cover` com `object-position: 50% 38%` no desktop (vídeo retrato recortado em hero paisagem — foco nas crianças/comida) e `50% 45%` no mobile; `.hero::before` virou overlay em camadas com tokens da paleta — fade para `--paper` na base (funde com a seção seguinte), brilho radial `--purple` translúcido no canto superior, profundidade na base, scrim `--ink` via `color-mix` para o texto e sombra superior; variante mobile com scrim vertical mais forte. Em `prefers-reduced-motion` o vídeo é ocultado também no CSS (sem JS, fica a foto).
- **Validação:** `npm run build` OK (49 módulos · CSS 62,61 kB · JS 268,38 kB); `GET /videos/hero.mp4` → 200 `video/mp4` (4.118.562 bytes) e `/images/hero-poster.jpg` → 200 no dev server; screenshots revisados em 1440px (vídeo visível à direita, texto legível à esquerda, fade fundindo no "Vídeos") e 390px — no mobile o screenshot headless de janela desktop sugere overflow, mas a medição via CDP com emulação real (390×844, `mobile: true`) mostra `scrollWidth == innerWidth == 390` e zero elementos excedentes (artefato da captura, não do layout). A parte "vídeo cobrir o header" da Tarefa 88 **não** foi incluída — o header roxo escuro da T107 foi mantido sobre o vídeo.

### Tarefa 115 — Vídeo do hero não tocava (só a imagem)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "na real é video e não imagem" — o hero mostrava imagem parada, não o vídeo.
- **Diagnóstico (via CDP/Chromium headless):** na T114, `.hero-video` estava **ausente do DOM** (`matchMedia reduced-motion = false`): o `play()` do `useEffect` rejeitava e o `catch` desmontava o vídeo com `setVideoEnabled(false)`. Removido esse caminho, o elemento passou a montar, mas ficava `paused=true, readyState=0` — o `autoPlay` não disparava (prop `muted` do JSX nem sempre aplica a propriedade `muted` no Chrome, e sem ela o autoplay é bloqueado).
- **Correção:** branch `feature/corrigir-video-hero`; `Hero.jsx`: `muted` forçado no ref callback (`el.muted = true`), `tryPlay()` no mount e no evento `canplay`, guarda `if (video.paused)` antes de cada `play()` e **nenhum erro de play desmonta o vídeo**; `IntersectionObserver` só pausa fora da tela.
- **Validação:** `npm run build` OK (49 módulos · CSS 62,61 kB · JS 268,49 kB); CDP em 1440px **com e sem** `--autoplay-policy=no-user-gesture-required`: `paused=false`, `readyState=4`, `currentTime` avançando entre amostras (0,82s → 3,89s com flag; 0s → 2,15s sem flag) — vídeo efetivamente tocando, não o poster.

### Tarefa 116 — Fundo do hero mais bonito + botão de som do vídeo
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "mude o background, deixe mais bonito, e se puder colocar um player para aparecer o audio".
- **Áudio:** confirmado no MP4 (trilha AAC `mp4a`/`soun` presente, via varredura de boxes pois não há ffprobe no ambiente) — o vídeo já tinha som, só tocava mudo pelo autoplay.
- **Implementado:** branch `feature/hero-mais-bonito-som`. **Visual:** `.hero-video` com `filter: saturate(1.12) contrast(1.05)` (o vídeo do WhatsApp vem lavado); `.hero::before` refeito em camadas — fade da base para a cor exata da seção Vídeos (`color-mix(--cyan-dark 22%, --white)`, transição invisível, corrigindo o fade anterior para `--paper` que destoava), brilhos radiais roxo (26%) e verde (16%) translúcidos, profundidade na base, scrim para o texto mais forte à esquerda e mais leve à direita (vídeo respira); novo `.hero::after` com vinheta cinematográfica + faixa de luz diagonal suave; `.hero-grid` com `z-index: 2`.
- **Player de áudio:** botão `.hero-sound` em pílula de vidro fosco (blur, borda/sombra translúcidas) no canto inferior direito do hero, ícone de alto-falante com/sem ondas + rótulo "Ativar som"/"Som ligado", `aria-pressed` e `aria-label` alternando. Clique: `video.muted=false, volume=0.9, play()`; segundo clique religa o mute. Ref estabilizado com `useCallback` para o callback não religar o mute a cada render do estado. Não renderiza em `prefers-reduced-motion` (mesmo regime do vídeo); tamanho menor no mobile.
- **Validação:** `npm run build` OK (49 módulos · CSS 64,00 kB · JS 269,43 kB); CDP 1440px — antes: tocando mudo (`paused=false`), botão "Ativar som"/`aria-pressed=false`; após clique: `muted=false, volume=0.9`, "Som ligado"/`true`; segundo clique volta a `muted=true`. Screenshot via CDP (`Page.captureScreenshot`) em 1440px conferido: H1 branco `opacity=1` (a captura anterior via CLI pegou a animação de entrada `rise` no meio — artefato, confirmado por medição), fade da base fundindo sem costura na seção Vídeos e botão visível no canto — o frame diverso do anterior prova o vídeo em movimento.

### Tarefa 117 — Fade branco do hero trocado por degradê roxo
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "mude aquele background transparente branco, coloque um melhor com cor melhor" — o véu branco translúcido no rodapé do hero (introduzido na T116 para fundir com a seção Vídeos) lavava a parte baixa do vídeo.
- **Implementado:** branch `feature/hero-fade-roxo`; apenas `src/index.css`: a primeira camada do `.hero::before` (desktop e mobile) deixou de ser `color-mix(--cyan-dark 22%, --white)` e virou degradê `to top` de `--purple-dark` 82% → `--purple` 34% → transparente (46%), com a camada de profundidade `--ink` reduzida (42%→26%) para não duplicar o escurecimento. O roxo é o da moldura header/rodapé (T107), então o hero passa a ter respiro roxo em cima e embaixo. A transição para a seção Vídeos virou borda de seção nítida (roxo → azul-claro), em vez de fusão invisível.
- **Validação:** `npm run build` OK (49 módulos · CSS 64,11 kB · JS 269,43 kB); screenshot CDP 1440px conferido — sem véu branco, degradê roxo subindo da base, texto/botões legíveis, H1 `opacity=1`; vídeo segue tocando (`paused=false` no script de captura).

### Tarefa 118 — Vídeo do hero aparecendo mais
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "deixe o video aparecendo mais" — as camadas de overlay da T116/T117 estavam abafando o vídeo.
- **Implementado:** branch `feature/hero-video-mais-visivel`; apenas `src/index.css`. `.hero::before` (desktop): scrim 90deg de 92/74/38/30% para 84/56/20/8%, sombra do topo 42%→20%, profundidade `--ink` 26%→10%, brilhos roxo 26%→12% e verde 16%→7%, e o degradê roxo da base aliviado (82%→52% de `--purple-dark`, transparente a 34% em vez de 46%). `.hero::after`: vinheta 34%→16% e faixa de luz 9%→5%. Vídeo: `filter` com `brightness(1.07)` somado a saturação 1.18/contraste 1.06. Mobile: scrim vertical 82/64/84% → 74/52/76% e mesmo alívio no roxo. Para compensar o texto sobre vídeo mais visível, sombras do H1 e do lead ganharam camada curta mais forte.
- **Validação:** `npm run build` OK (49 módulos · CSS 64,18 kB · JS 269,43 kB); screenshot CDP 1440px conferido lado a lado com o da T117 — crianças grandes e nítidas no centro/direita, bebê visível embaixo, roxo só como toque na base, H1/lead/botões legíveis (H1 `opacity=1` medido), vídeo tocando.

### Tarefa 119 — Verificar README e fazer push do projeto
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "verifique o read depois faça um push do projeto" (seguido de "readme.md") — reler o `README.md` (e o `tarefas.md`, conforme o protocolo) e publicar os commits locais no GitHub.
- **Diagnóstico:** `README.md` e `tarefas.md` relidos na íntegra; branch `develop` limpa e 12 commits à frente de `origin/develop` (T113–T118: dev local, vídeo do hero, correções, som e overlays), remote `origin` = `github.com/michelcodingDev/salao`; `main` sincronizada com `origin/main` (sem promoção para produção nesta tarefa). Divergências de texto do README (números de build, pendências já resolvidas nas T57/T58) seguem registradas na Tarefa 84, pendente na fila — não foram corrigidas aqui para manter o push enxuto.
- **Implementado:** branch `feature/push-projeto` a partir de `develop`; registro desta tarefa; merge fast-forward em `develop` e `git push origin develop` (13 commits publicados no total: os 12 já existentes + o registro da T119).
- **Validação:** `npm run build` OK (49 módulos · CSS 64,18 kB · JS 269,43 kB); `git status` limpo antes do commit, apenas `tarefas.md` alterado.

### Tarefa 120 — Corrigir o erro do MCP `laravel-boost`
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "'laravel-boost' está com 'error' aqui em MCP" — o servidor MCP do Laravel Boost aparece como falho no OpenCode.
- **Diagnóstico:** `opencode mcp list` → `✗ laravel-boost failed: Request timed out`. As configs (`opencode.json` da raiz e `admin/opencode.json`) estavam no formato V1 (`mcp.laravel-boost` direto, sem `cwd`, sem timeout, sem `protocol`), enquanto o OpenCode V2 usa `mcp.servers` — e o probe do protocolo 2026-07-28 + startup padrão de 30s estoura com o boot frio do PHP neste PC (`php artisan --version` levou 122s a frio × 2,2s quente). A config comprovadamente funcional do projeto `chat` usa V2 + `protocol: "legacy"` + timeouts de 120s + caminho absoluto/`cwd` + `--no-interaction`.
- **Implementado:** branch `feature/corrigir-mcp-laravel-boost`; `admin/opencode.json` (versionado, `cwd: "."`) e `opencode.json` da raiz (local/gitignored, caminho absoluto + `cwd` em `admin/`) migrados para o formato V2 espelhando a config do projeto `chat` (`mcp.servers`, `protocol: "legacy"`, startup/catalog 120000 ms, execution 600000 ms, `--no-interaction`); merge fast-forward em `develop` e push.
- **Validação:** `opencode mcp list` saiu de `failed` para `pending` e o log registrou `mcp connected server=laravel-boost tools=9` (15:32:49); chamada real `database-connections` respondeu (default `mysql`); catálogo da sessão passou a listar as 9 ferramentas do Boost. `npm run build` OK (49 módulos · CSS 64,18 kB · JS 269,43 kB). Se o `/mcps` ainda mostrar erro na tela, reconectar o servidor por lá ou reabrir a sessão — o servidor já sobe conectado.

### Tarefa 121 — Colocar o site em produção (etapa 1: Laravel no ar)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "preciso colocar o site pra produção", esclarecido em seguida: "irei colocar o laravel no ar primeiro" — a API/painel Laravel (`admin/`) entra no ar antes; o front (`dist/`) é plugado depois. Pedido seguinte do cliente: exportar o banco com os dados para a raiz do projeto `admin`.
- **Diagnóstico:** domínio `xn--espaovilarenata-hmb.com.br` sem DNS (nenhum A/CNAME, porta 443 sem resposta — mesmo bloqueio da T94); nenhum artefato de deploy no repo (sem Dockerfile/vhost/CI); front consome a API via `VITE_API_URL` (build-time) ou `/api/v1` relativo no mesmo domínio (`src/lib/api.js`), então funciona tanto com o Laravel no mesmo domínio (proxy `/api`) quanto em subdomínio. Banco local: MySQL `salão` (Laragon, root sem senha), 32 tabelas.
- **Implementado:** branch `feature/colocar-site-em-producao`; `admin/.env.production.example` (valores de produção, placeholders) + exceções/ignores no `.gitignore`; **exportação do banco com dados** para `admin/database-export.sql` (118.469 bytes, 32 tabelas, 107 registros — attractions 6, packages 3, package_features 14, gallery_photos 9, menu_items 5, videos 3, testimonials 6, faqs 6, users 1). O `mysqldump` truncou o nome `salão` no encoding do console (erro 1049) mesmo via PHP, então o dump foi gerado via PDO (`SHOW CREATE TABLE` + `INSERT`s, utf8mb4, binários em hex); script temporário removido após o uso. O dump é local/gitignored (contém usuários/sessões — nunca commitar); merge fast-forward em `develop` e push só do preparo versionado. **Login do painel alinhado** (pedido do cliente): o usuário real do banco é `editor@salao.com` ("Editor de Conteúdo"), cuja senha **não** conferia com a documentada (`admin@salao.com`/`admin123456` da T63) — senha redefinida para a documentada, hash correspondente atualizado também dentro do `database-export.sql`, `ADMIN_EMAIL` do `.env.example` corrigido e credenciais registradas no `README.md` (seção Admin) a pedido do cliente. ⚠️ Trocar a senha no primeiro acesso em produção.
- **Validação:** restauração do dump num banco temporário (`CREATE DATABASE` + import via cliente mysql) → exit 0 e contagens conferidas (packages=3, attractions=6, gallery=9, users=1, videos=3); banco de teste apagado em seguida. `npm run build` OK (49 módulos · CSS 64,18 kB · JS 269,43 kB). **Para publicar:** criar o banco no host, importar `admin/database-export.sql`, copiar `.env.production.example` → `.env` (preencher banco/APP_KEY), `composer install --no-dev`, `php artisan migrate --force` (não é preciso se importar o dump completo), `key:generate`, `storage:link`, `optimize` — e apontar o DNS do domínio para o host.
- **Atualização:** Laravel publicado pelo cliente em `https://espacovilarenata.42web.io` (InfinityFree) e verificado: raiz responde o app Laravel, `GET /api/v1/site` devolve o conteúdo real do banco e `/dashboard` carrega o TyroLabs (o host tem desafio anti-bot em JS — curl puro recebe a página de desafio; via navegador funciona). Front de produção gerado com `VITE_API_URL=https://espacovilarenata.42web.io/api/v1` (URL conferida no bundle) e empacotado em `site.zip` (8,8 MB, local/gitignored) para upload numa subpasta do mesmo host — mesmo domínio evita CORS e o desafio anti-bot nas chamadas da API. `APP_URL` do `.env.production.example` e README atualizados para a URL real. Falta só o upload do `site.zip` pelo cliente. **Correção posterior:** o cliente mudou o Laravel para o subdomínio `https://adminvilarenata.42web.io` (verificado: raiz, `/api/v1/site` com dados reais e `/dashboard` TyroLabs respondendo). Teste cross-origin via CDP (preview local → API do novo subdomínio): fetch **bloqueado por CORS** — o anti-bot do InfinityFree devolve a página de desafio JS sem `Access-Control-Allow-Origin` para origens externas. Conclusão: o front precisa ser servido do **mesmo subdomínio** do Laravel (ex.: `/site/`); bundle refeito com `VITE_API_URL=https://adminvilarenata.42web.io/api/v1` (conferido no bundle) e `site.zip` regenerado (8,8 MB). README e `.env.production.example` atualizados para a nova URL. **CORS explícito:** criado `admin/config/cors.php` (não existia — valia o default `*` do framework) com origens permitidas `https://espacovilarenata.42web.io`, `https://adminvilarenata.42web.io` e localhost 5173/4173; validado localmente (GET com Origin permitida devolve o header específico, origem estranha não recebe, preflight OPTIONS 204) e Pint OK. Arquivo único para upload no servidor (+ apagar `bootstrap/cache/*.php` lá para forçar a config nova). Se o bloqueio persistir após o upload, a causa é o anti-bot do InfinityFree interceptando antes do Laravel e o fallback continua sendo o front no mesmo subdomínio. **Confirmado ao vivo (antes/depois do upload):** via CDP com perfil limpo, a partir da página do front em `espacovilarenata.42web.io`, o fetch para `adminvilarenata.42web.io/api/v1/site` morre com `ERR_FAILED` e nenhuma resposta da API aparece na camada de rede; o curl reproduz a página de desafio anti-bot (openresty/`aes.js`) no lugar do JSON. Ou seja, a interceptação acontece na borda do InfinityFree, antes do PHP — o `cors.php` está correto, mas não tem como resolver cross-subdomínio nesse host. Correção definitiva: servir o front do mesmo subdomínio do Laravel (`adminvilarenata.42web.io/site/`). **Estrutura de pasta única (hospedagem sem novos subdomínios):** cliente perguntou se site e admin podem ficar na mesma pasta — preparado em `deploy-infinityfree/`: front na raiz do domínio consumindo `/admin/api/v1` relativo (bundle conferido), `public/` adaptado em `admin/` (`index.php` apontando para `../painel`, `.htaccess` com `RewriteBase /admin/`, Pint OK) e núcleo completo em `painel/` protegido por `.htaccess` deny-all; `APP_URL` alvo `https://espacovilarenata.42web.io/admin`; passo a passo em `deploy-infinityfree/INSTRUCOES.txt`. Falta só o upload/aplicação no File Manager pelo cliente. **Zip único da raiz:** gerado `site-admin-raiz.zip` (34.312.382 bytes, 11.518 entradas reabertas e conferidas: front na raiz + núcleo/`vendor` + `index.php`/`.htaccess` de `deploy-infinityfree/raiz/`; sem `.env`, sem sqlite local, sem dump e sem `test_*.php`) para extrair direto no `htdocs` de `espacovilarenata.42web.io` — site em `/`, painel em `/dashboard`, API em `/api/v1` relativo; `.env` do servidor é preservado (`APP_URL` sem `/admin` nessa estrutura). A primeira tentativa de compactação (nível Optimal) foi interrompida e gerou zip incompleto ("cannot open"); refeita com compressão Fastest e validada. Passo a passo da variante raiz em `deploy-infinityfree/INSTRUCOES.txt`. **Verificação final:** o cliente extraiu o zip único na raiz de `espacovilarenata.42web.io`; ao vivo conferido — bundle novo (`index-CjQQion-.js`) servido, `GET /api/v1/site` devolvendo o JSON real do Laravel e `/dashboard` (TyroLabs) no mesmo domínio, página renderizando sem skeleton. O erro de CORS reportado em seguida era **cache do navegador** do cliente com o bundle antigo (`index-DBQju4gX.js`, que apontava para o subdomínio `adminvilarenata`); com hard refresh o fetch passa a ser same-origin (`/api/v1/site`). Site + admin em produção, no mesmo domínio/pasta.

### Tarefa 122 — Usuário administrador com acesso total ao painel
- **Status:** ✅ Concluída
- **Descrição:** Cliente: o usuário atual do admin não consegue inserir vídeos, cardápio, fotos, nada — criar um usuário com acesso aos menus necessários para alimentar o site.
- **Diagnóstico:** o único usuário (`editor@salao.com`) tem só o papel `editor` e a tabela `privileges` está vazia. Os CRUDs de conteúdo liberam por slug de papel (`admin`/`manager`/`editor` em `config/tyro-dashboard.php`), mas a sidebar de admin, os recursos de mídia/upload e as gestões de usuários/papéis exigem papel em `admin_roles` (`admin`/`super-admin`) — o editor fica de fora de tudo isso.
- **Implementado:** branch `feature/criar-usuario-admin-total`; criação de usuário com papéis `admin` + `super-admin` (slug `admin` está em todos os CRUDs e nos `admin_roles`), privileges do seeder do Tyro + wildcard `*` vinculados; mesmo usuário via SQL idempotente (`admin/criar-usuario-admin.sql`, local/gitignored) para o phpMyAdmin da hospedagem; credenciais atualizadas em `.env.example` e no README.
- **Validação:** hash da senha confere; `tyroRoleSlugs()` = `admin,super-admin`; simulação da decisão exata do `ResourceController::hasAccess()` (slugs do usuário × `roles` de cada recurso) liberou os 8 recursos (attractions, menu_items, gallery_photos, packages, testimonials, faqs, site_settings, videos). Script temporário de criação removido após o uso; escritas aditivas no banco local de dev (usuário/papéis/privileges), nenhuma destrutiva.

### Tarefa 123 — Corrigir rota `admin.videos.index` não definida (e proteger o CRUD de vídeos)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: ao logar com o novo usuário e abrir Vídeos, `RouteNotFoundException: Route [admin.videos.index] not defined`.
- **Diagnóstico:** `php artisan route:list` mostra os nomes **sem o ponto** (`admin.videosindex`, `admin.videosstore`…): o grupo em `routes/web.php` usava `->name('admin.videos')` (sem ponto final), então o Laravel concatenou direto nos nomes das ações — as views/controller chamam `admin.videos.index`, que nunca existiu. Bônus: o grupo de rotas não tinha middleware de autenticação (CRUD público na internet).
- **Implementado:** branch `feature/corrigir-rota-videos`; `routes/web.php` com `->name('admin.videos.')` + `->middleware('auth')` no grupo; Pint; merge fast-forward em `develop` e push. Em produção basta subir este único arquivo (`routes/web.php`).
- **Validação:** `php artisan route:list --name=admin.videos` com os 7 nomes pontuados (`admin.videos.index` etc.); `curl` sem autenticação em `/admin/videos` → 302 (redirige ao login); Pint aplicado em `routes/web.php`; `npm run build` OK. Arquivo único para produção: subir `routes/web.php` atualizado.

### Tarefa 124 — Traduzir a página de login do admin
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "traduza a página de login do admin" (produção em `https://espacovilarenata.42web.io/`).
- **Diagnóstico:** a view `login.blade.php` do pacote `tyro-login` tem os textos fixos em inglês (sem chaves de tradução) e não havia override no app (`resources/views/vendor/tyro-login/` inexistente).
- **Implementado:** branch `feature/traduzir-login-admin`; override publicado em `admin/resources/views/vendor/tyro-login/login.blade.php` e `layouts/auth.blade.php` com todos os textos visíveis traduzidos para PT-BR (títulos, labels, placeholders, botões, links, estados "Enviando...", aria-label do tema), sem tocar no vendor (skill do Tyro: extension over modification); merge fast-forward em `develop` e push. Em produção, subir os dois arquivos para os mesmos caminhos no servidor.
- **Validação:** `php artisan view:cache` OK; página local `/login` conferida via curl — "Acesse sua conta", "Esqueceu a senha?", "Entrar" e "Lembrar de mim" presentes, "Log in to your account" ausente (inglês restante apenas em comentário HTML invisível); `npm run build` OK.

### Tarefa 125 — Usuário só-conteúdo vendo apenas o menu Recursos
- **Status:** ✅ Concluída
- **Descrição:** Cliente: deve haver um usuário que só apareça o menu "Recursos" com seus submenus (Atrações, Cardápio, Galeria, Planos, Depoimentos, FAQs, Vídeos...).
- **Diagnóstico:** papéis não-admin usam a `user-sidebar`, que mostrava Menu (Painel/Perfil), Mídia e Recursos. O papel `editor` já está nas listas `roles` dos 8 recursos de conteúdo (acesso de CRUD liberado pelo `ResourceController::hasAccess`), então não é preciso usuário/papel novo — basta restringir a sidebar do usuário ao menu Recursos.
- **Implementado:** branch `feature/usuario-so-recursos`; no override publicado `admin/resources/views/vendor/tyro-dashboard/partials/user-sidebar.blade.php`, as seções Menu e Mídia ficaram sob `@if(false)` (perfil somente-conteúdo), mantendo só a seção Recursos filtrada por papel; o usuário `editor@salao.com` passa a ver apenas Recursos (+ logo e topbar). Admin continua com a sidebar completa.
- **Validação:** `php artisan view:cache` OK; login local como `editor@salao.com` via Chrome/CDP — sidebar exibindo apenas a seção RECURSOS com os 8 submenus (Atrações, Cardápio, Galeria, Planos, Depoimentos, FAQs, Configurações do Site, Vídeos), sem as seções Menu/Mídia; página `dashboard/resources/videos` aberta com botão Novo e registros (sem 403). Arquivo único para produção: subir `user-sidebar.blade.php` atualizado para `resources/views/vendor/tyro-dashboard/partials/`.

### Tarefa 126 — Senha do editor registrada no README
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "editor@salao.com qual senha? depois que pegar senha registre no readme".
- **Diagnóstico:** a senha do editor não constava no `README.md` (só o e-mail); localizada em `deploy-infinityfree/INSTRUCOES.txt` (`admin123456` — mesma senha já redefinida na Tarefa 121 para o usuário real do banco).
- **Validação:** `Hash::check('admin123456', ...)` contra o hash real do banco local via script temporário com bootstrap do Laravel → `Editor de Conteúdo | check_admin123456=OK` (script removido após a verificação); senha adicionada à linha do editor na seção Admin do `README.md`. Branch `feature/registrar-senha-editor-readme`.

### Tarefa 127 — Usuário só-conteúdo: apenas os menus necessários ao site
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "tem que ter um usuario que só apareça os menus necessários para alimentar o site".
- **Diagnóstico:** o mecanismo já existia desde a Tarefa 125 (papel `editor` sem os papéis admin da sidebar; `user-sidebar` com Menu/Mídia sob `@if(false)` e Recursos filtrado por papel), mas sem teste automatizado cobrindo o comportamento.
- **Implementado:** branch `feature/usuario-so-menus-conteudo`; teste `admin/tests/Feature/EditorContentMenusTest.php` (papel editor liberado nos 8 recursos de conteúdo; como editor, `/dashboard` mostra só a seção Recursos — Atrações, Cardápio, Galeria, Planos, Depoimentos, FAQs, Configurações do Site, Vídeos — sem Biblioteca de Mídia, Meu Perfil e Link de Convite). Nenhuma mudança de comportamento foi necessária.
- **Validação:** `php artisan test --compact --filter=EditorContentMenusTest` → ✅ 2 testes / 23 assertions (133s); Pint aplicado no teste. Usuário: `editor@salao.com` (senha no README, Tarefa 126).

### Tarefa 128 — Corrigir o erro do MCP `laravel-boost`
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "próxima tarefa é corrigir o MCP que está aparecendo 'laravel-boost = erro'".
- **Diagnóstico:** `opencode mcp list` → `✗ laravel-boost failed: Request timed out` (log `2026-12-19T14:20:45Z`), apesar de connects `tools=9` mais cedo no mesmo dia — falha intermitente de boot frio. As configs já estavam em V2 com timeouts de 120s (Tarefa 120), insuficientes para o boot frio do PHP neste PC; probe direto `initialize` no `php artisan boost:mcp` respondeu normalmente. Sem cache de configuração, `php artisan --version` levou 22,5s aquecido (122s a frio na T120).
- **Implementado:** branch `feature/corrigir-mcp-boost-t128`; `startup`/`catalog` de 120000 → 300000 ms em `admin/opencode.json` (versionado) e no `opencode.json` da raiz (local/gitignored); `php artisan config:cache` local (artefato gitignored em `bootstrap/cache/`) — boot do Artisan caiu de 22,5s para 2,2s.
- **Validação:** `opencode mcp list` → `✓ laravel-boost connected`; chamada real `database-connections` via MCP respondeu (default `mysql`) e o catálogo da sessão passou a listar as 9 ferramentas do Boost. Se o `/mcps` ainda mostrar erro na tela, reconectar o servidor por lá ou reabrir a sessão.

### Tarefa 129 — Login com logo Espaço Vila Renata e fundo da marca
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "no login coloca a logo do espaço vila renata e a cor de fundo que combine com a logo".
- **Implementado:** branch `feature/login-logo-vila-renata`; logo copiada de `public/images/logo-vila-renata.webp` (site, 143 KB, fundo transparente) para `admin/public/images/logo-vila-renata.webp`; branding do `tyro-login` com `app_name` "Espaço Vila Renata", logo `/images/logo-vila-renata.webp` e altura de 72px (`admin/config/tyro-login.php` + `TYRO_LOGIN_*` no `.env.example`); fundo papel `#eef7e5` com manchas radiais suaves nas cores da logo (verde `#70b808`, rosa `#f888c0`, roxo `#b878f0`, ciano `#60d0f0`) e formulário em card branco com borda/sombra — dark mode em tinta petróleo (`#0d272c`/`#122f36`) — no override `login.blade.php`.
- **Validação:** Pint ✅; `config:cache`/`view:cache` ✅ (`config:show tyro-login.branding` confere os três valores); `GET /login` contém título, `<img>` da logo e `#eef7e5`, e `GET /images/logo-vila-renata.webp` → 200. Em produção, subir `admin/public/images/logo-vila-renata.webp` junto do override/da config (na estrutura raiz o front já serve a mesma logo em `/images/`).

### Tarefa 130 — Opção de mostrar senha no login
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "coloque uma opção de mostrar senha".
- **Implementado:** branch `feature/mostrar-senha-login`; botão olho (mostrar/ocultar) dentro do campo de senha no override `login.blade.php` — `type="button"`, `aria-label` alternando Mostrar/Ocultar senha, `aria-pressed`, `aria-controls="password"`, ícones olho/olho-riscado, foco visível e padding-right no input; o `autocomplete="current-password"` foi preservado. Sem alteração no envio do formulário.
- **Validação:** `view:cache` ✅; `GET /login` contém `password-wrapper`, `#toggle-password` com `aria-label="Mostrar senha"` e o listener de alternância. Arquivo único para produção: subir `login.blade.php` atualizado.

### Tarefa 131 — Mensagens de erro de autenticação em PT-BR
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "'These credentials do not match our records.' traduzir todas mensagem de erro".
- **Diagnóstico:** a mensagem vinha da chave `auth.failed` do framework em inglês (o `LoginController` do pacote usa `__('auth.failed')`); o `admin` não tinha pasta `lang/` e o `APP_LOCALE` era `en`. O pacote ainda tem defaults configuráveis em inglês (captcha, OTP, login social) e strings fixas no vendor para fluxos desativados por padrão (magic links, social, OTP e 2FA desligados via env).
- **Implementado:** branch `feature/traduzir-erros-auth`; criados `admin/lang/pt_BR/auth.php`, `passwords.php` e `validation.php` completos e traduzidos (paridade de chaves com os arquivos `en` do framework; atributos amigáveis como e-mail/senha/confirmação de senha); `APP_LOCALE=pt_BR` no `.env.example` (versionado) e no `.env` local, com cache de config renovado (`app.locale = pt_BR`); defaults traduzidos em `config/tyro-login.php` (captcha, OTP, `social.messages.*`) e nova chave `suspension.message` em português. Strings fixas do vendor em fluxos desativados não foram editadas (vendor não é versionado) — se algum deles for ativado, publicar o override na ocasião.
- **Validação:** `AuthErrorMessagesPtBrTest` → ✅ 5 testes / 10 assertions (traduções + paridade de chaves); Pint ✅; login real com senha errada via HTTP exibe “Essas credenciais não correspondem aos nossos registros.” no alerta e no campo, sem a versão em inglês. **Produção:** subir `lang/pt_BR/` + `config/tyro-login.php`, atualizar `APP_LOCALE=pt_BR` no `.env` do servidor e renovar o cache (`php artisan config:clear && php artisan config:cache`).

### Tarefa 132 — Logo Espaço Vila Renata no painel admin
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "só faltou a logo no admim" e "na página de login também" (a do login já tinha entrado na Tarefa 129).
- **Implementado:** branch `feature/logo-no-admin`; branding do `tyro-dashboard` com `app_name` "Espaço Vila Renata", `logo`/`favicon`/`sidebar_logo` em `/images/logo-vila-renata.webp` (mesmo arquivo do login, em `admin/public/images/`) e `sidebar_logo_shape = rectangle` (logo larga com `object-fit: contain`, sem o corte circular) em `config/tyro-dashboard.php` + `TYRO_DASHBOARD_*` no `.env.example`; nos overrides `admin-sidebar`/`user-sidebar`, caminhos absolutos (`/...`) são usados direto, sem `Storage::url()` (que montaria `/storage/...`).
- **Validação:** Pint ✅; `config:cache`/`view:cache` ✅ (`config:show` confere sidebar_logo e shape); `EditorContentMenusTest` → ✅ 2 testes / 24 assertions (inclui assert da logo na sidebar do editor); `GET /login` reconfere o `<img>` da logo. O E2E HTTP autenticado via curl esbarrou em redirect para `/login` (sessão/lockout das tentativas), substituído pelo teste feature com `actingAs` na mesma rota/layout. **Achado:** o redirect pós-login padrão do pacote cai na welcome (`/`), não no painel — registrado como Tarefa 133. **Produção:** subir config + os dois sidebars e renovar os caches.

### Tarefa 133 — Redirect pós-login para `/dashboard`
- **Status:** ✅ Concluída
- **Descrição:** Cliente confirmou ("sim") a execução da tarefa registrada a partir do achado na Tarefa 132.
- **Diagnóstico:** `redirects.after_login` tinha default `/` em `config/tyro-login.php` (a welcome de `routes/web.php`, sem sidebar); todos os fluxos de conclusão de login do pacote (senha, OTP, passkey, 2FA, social e reset com login automático) lêem essa única chave.
- **Implementado:** branch `feature/redirect-pos-login-dashboard`; default de `after_login` alterado para `/dashboard` em `config/tyro-login.php` + `TYRO_LOGIN_REDIRECT_AFTER_LOGIN=/dashboard` no `.env.example`; teste `AdminLoginRedirectTest`.
- **Validação:** Pint ✅; cache de config renovado (`config:show tyro-login.redirects.after_login` → `/dashboard`); `AdminLoginRedirectTest` → ✅ 2 testes / 7 assertions — a 1ª rodada falhou com 419 (o pacote não usa o bypass de CSRF padrão dos testes), ajustada para o fluxo real (`GET /login` + `_token` da sessão) e aprovada na 2ª. **Produção:** subir `config/tyro-login.php` (o default resolve se a env não estiver setada no servidor) e renovar o cache de config.

### Tarefa 134 — Logo visível no login em tema escuro
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "http://localhost:8000/login cadê a logo? em cima do texto? Acesse sua conta?"
- **Diagnóstico:** o `<img>` da logo estava no HTML, mas invisível para quem está em tema escuro: o CSS do pacote tem `html.dark .logo-light { display: none }` e só exibe `.logo-dark` no escuro — e a Tarefa 129 configurou apenas a logo do tema claro. O tema vem do `localStorage`/preferência do sistema, definido no layout de auth.
- **Implementado:** branch `feature/corrigir-logo-login-tema-escuro`; `branding.logo_dark` com o mesmo default `/images/logo-vila-renata.webp` em `config/tyro-login.php` + `TYRO_LOGIN_LOGO_DARK` no `.env.example` (cores vibrantes legíveis nos dois temas); teste passou a cobrir as duas variantes no `/login`.
- **Validação:** Pint ✅; cache de config renovado (`logo_dark` conferido via `config:show`); `AdminLoginRedirectTest` → ✅ 3 testes / 11 assertions; `GET /login` servido contém `<img class="logo-light">` e `<img class="logo-dark">` com o mesmo `src`. **Produção:** subir a config (e a env) junto do lote T129–T133 e renovar o cache; no navegador, Ctrl+F5 se a página antiga estiver em cache.

### Tarefa 135 — Logo quebrada no servidor local do PHP
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "logo esta quebrada" (página de login).
- **Diagnóstico:** `GET /images/logo-vila-renata.webp` retornava `200` com `Content-Type: text/html` (HTML do Laravel, com cookies de sessão): o servidor local usado nos testes (`php -S -t public public/index.php`) roteia 100% das requisições pelo front-controller, inclusive arquivos estáticos — o navegador não exibe HTML como imagem. A validação da Tarefa 129 olhou só o status 200, não o content-type. Em produção (Apache) o estático é servido direto e não era afetado.
- **Implementado:** branch `feature/logo-quebrada-servidor-php`; adicionado `admin/server.php` (router padrão do Laravel: retorna `false` para arquivo existente em `public/`, servindo o estático direto, e só então carrega o front-controller — o `php artisan serve` também passa a usá-lo); servidor local reiniciado com `php -S 127.0.0.1:8000 -t public server.php`.
- **Validação:** Pint no `server.php` ✅; `HEAD /images/logo-vila-renata.webp` → `200`, `Content-Type: image/webp`, `Content-Length: 143462` (tamanho exato do arquivo); `GET /login` → 200. Nenhuma mudança nas views/config da logo.

### Tarefa 136 — Registrar o login do editor no README
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "registre o login no readme" (login do editor só-conteúdo, informado na conversa).
- **Implementado:** branch `feature/registrar-login-editor-readme`; na seção Admin do `README.md`, a linha do editor virou **Login do editor (somente-conteúdo)** explícita: URL `http://localhost:8000/login`, credenciais `editor@salao.com` / `admin123456` (já conferidas no banco na Tarefa 126) e os menus que ele vê (apenas **Recursos**: Atrações, Cardápio, Galeria, Planos, Depoimentos, FAQs, Configurações do Site, Vídeos — sem Painel/Perfil/Mídia/admin).
- **Validação:** credenciais conferidas contra o hash no banco na Tarefa 126 e login real exercitado nas Tarefas 127/133; `npm run build` ✅ (alteração só de documentação).

### Tarefa 137 — Restaurar banco local apagado por testes com config cacheada
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "esses dados `editor@salao.com` / `admin123456` não estão entrando".
- **Diagnóstico:** o editor **não existia mais** no banco local (`users` = 0, junto de packages/attractions/roles zerados). Causa: o `config:cache` criado localmente na Tarefa 128 fez os testes com `RefreshDatabase` das Tarefas 132/133 ignorarem o sqlite `:memory:` do `phpunit.xml` (config cacheada sobrepõe env) e executarem `migrate:fresh` no MySQL local real (`salão`). Os 302/E2Es falhos durante a T132 eram a mesma causa raiz (testes em paralelo apagando as tabelas). **Produção não foi afetada** (banco separado no host; nenhum teste rodou lá).
- **Restauração:** branch `feature/restaurar-banco-local`; importado `admin/database-export.sql` (118.469 bytes, 107 registros, 18/12) via cliente MySQL utf8mb4 — contagens voltaram (users 1, packages 3, attractions 6, roles 1); editor conferido no hash (`admin123456` OK, não suspenso, papel `editor`); admin local recriado com a senha documentada e papéis `admin`+`super-admin` (o dump é anterior à T122). Scripts temporários de diagnóstico/restauração removidos.
- **Prevenção:** cache de config local removido (`config:clear` — não recachear no ambiente de dev; os timeouts de 300s do MCP da T128 dispensam a economia de boot) e trava em `tests/TestCase.php`: se existir `bootstrap/cache/config.php` apontando para banco ≠ `:memory:`, o setUp aborta com instruções antes de qualquer `migrate:fresh`. Bônus: defaults de lockout traduzidos (`message`/`title`/`subtitle`, que a T131 não alcançou) e favicon do dashboard corrigido nos 3 layouts (caminho absoluto direto, sem `/storage//`).
- **Validação:** Pint ✅; `EditorContentMenusTest` → ✅ 2 testes / 24 assertions em 6,2s **com as contagens reais intactas ao final** (users 2, packages 3, attractions 6, roles 3); login HTTP real do editor → `200` em `/dashboard` com `sidebar-logo-img` e seção Recursos (redirect da T133 funcionando); favicon do dashboard → `/images/logo-vila-renata.webp`.

### Tarefa 138 — Tabelas do admin: visual, menos colunas, miniaturas, ações dropdown e ordenação nativa
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "melhore as tabelas da página, deixe mais bonitas, remova colunas desnecessárias e quando o menu galeria etc onde coloca imagem, coloque uma coluna para mostra a miniatura da imagem"; refinamentos: "remova colunas como ordem, acentos", "em ações coloque um menu drop para obter mais espaço", "coloque ordenação de tabelas usando do próprio tyro" e "menu configuração do site é em baixo de vídeos".
- **Implementado:** branch `feature/melhorar-tabelas-admin`; `hide_in_index` em `config/tyro-dashboard.php` para as colunas desnecessárias das listas (continuam nos formulários) — **Ordem** e **Acento** de todos os recursos, descrições/crédito/tags/ícone/pacotes (cardápio), posições/profundidade/rotação/largura/mobile/cor (galeria), slug/tagline/fundo/preços (planos), cargo/depoimento/fonte (depoimentos), resposta (FAQ), subtítulo/URL (vídeos). No override `resources/index`: miniatura (`.resource-thumb`) nos campos Imagem/Capa com resolução `asset()` se o arquivo está em `public/`, senão `Storage::url()`; ações só em dropdown ⋮ (Visualizar/Editar/Excluir, fecha ao clicar fora/Esc, `aria-haspopup/expanded`); ordenação nativa do Tyro — campos visíveis com `'sortable' => true` na config e cabeçalho clicável/teclado recarregando com `sort_by`/`sort_dir` (ordenação executada pelo controller do pacote). Recurso `site_settings` movido para depois de `videos` no config — **Configurações do Site** agora fica abaixo de **Vídeos** no menu. CSS das tabelas no override de estilos usando só variáveis do tema (cabeçalho muted uppercase, hover nas linhas, miniatura com borda/sombra, menu do dropdown, `prefers-reduced-motion`). Imagens `espaco/`+`cardapio/`+`momentos/` copiadas do site para `admin/public/images/` (a miniatura precisa do arquivo no admin). Bug pré-existente exposto pelo teste: os 8 models de conteúdo usavam `Cache::` sem importar o facade no `invalidateCache()` (salvar pelo painel quebraria) — import adicionado nos 8.
- **Validação:** Pint ✅; `view:cache` ✅; `ResourceTablesTest` → ✅ 3 testes / 14 assertions (miniatura + dropdown + ausência de Posição X/Ordem/Acento; ordenação asc/desc por `sort_by=label`; sidebar com Vídeos antes de Configurações do Site) **com as contagens reais intactas** (users 2, packages 3, attractions 6, gallery 9); HTTP `GET /dashboard/resources/gallery_photos` como editor → 200 com `.resource-thumb` (`images/momentos/*.webp`) e `actions-dropdown-toggle`, sem as colunas técnicas. **Produção:** subir config + overrides (`resources/index`, `styles`) + models + `admin/public/images/{espaco,cardapio,momentos}` e renovar o cache de views.

### Tarefa 141 — Planos: Título/Subtítulo + repetível “O que terá no plano” e selos Ativo Sim/Não
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "em planos as colunas devem ser titulo, subtitulo deve ter um campo onde eu possa adicionar o que terá no plano ex.: coloco Piscina de bolinha ai um botão + onde eu clico aparece outro campo que eu possa adicionar por ex.: Cama elástica"; refinamento: "nas colunas ativo em todas menus deve ser sim ou não com label verde para sim e label amarelo para não".
- **Implementado:** branch `feature/planos-features-repetivel`. Lista de Planos só com **Título** (`name` renomeado), **Subtítulo** (`tagline` renomeado e visível) e **Ativo** (Demais campos já estavam ocultos; `featured` também ocultado). Novo campo repetível `features_repeater` (`feature_list`) no formulário de Planos: inputs `features[]` com botão **+ Adicionar item** e botão − por linha (JS nos overrides de criar/editar, ao lado da dropzone); ao salvar, a trait de cache sincroniza a tabela `package_features` existente (limpa e regrava na ordem digitada, via `Package::syncFeaturesFromRequest` chamado no evento `saved`) — a API e o site já consumiam essa tabela, sem migration. Selo **Ativo** padronizado em todas as listas: `Sim` em verde (`.badge-success` reforçado) e `Não` em amarelo (`.badge-warning`, escopo `.table-container`, só variáveis do tema).
- **Validação:** Pint ✅; `view:cache` ✅ (sem cache de config); `PackagesFeaturesTest|ResourceTablesTest` → ✅ 9 testes / 47 assertions (índice só Título/Subtítulo/Ativo; criar com `features` incluindo item vazio grava só os preenchidos em ordem; edição substitui a lista; repetível no form sem campo Ordem; selos Sim/Não), **banco real intacto**; HTTP como editor: índice de Planos → 200 com cabeçalhos Título/Subtítulo e badges, criar → 200 com `data-feature-repeater` e dropzone de imagem.

### Tarefa 142 — Ordem arrastada persiste ao atualizar e reflete no site
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "em ordenar coluna eu mudo a posição mas ao atualizar ele volta para posição anterior e isso deve ser alterado no site tbm dependendo da posição que foi colocada no admim deve colocar no site".
- **Diagnóstico:** o endpoint de reorder salvava `sort_order` corretamente (testes da T140), mas o campo **não era `sortable`** na config — o controller do Tyro só ordena por campos marcados, então o redirect pós-drag com `sort_by=sort_order` era ignorado e a lista voltava ao padrão `created_at desc`. A API do site já ordenava tudo por `sort_order` (controllers `Api\*`), exceto a relação `features` do pacote, que não tinha ordem explícita.
- **Implementado:** branch `feature/ordem-arrastada-persiste`; `'sortable' => true` nos campos `sort_order` dos 7 recursos com ordem (continuam ocultos na lista e no formulário); no índice, sem `sort_by` na URL a página redireciona (via `location.replace`, preservando os demais parâmetros) para `sort_by=sort_order&sort_dir=asc` — usando a ordenação nativa do Tyro; relação `Package::features()` ordenada por `sort_order, id`.
- **Validação:** Pint ✅; `view:cache` ✅ (sem cache de config); `ResourceTablesTest` → ✅ 7 testes / 37 assertions (novo: lista com `sort_by=sort_order` mostra B(1) antes de A(2) apesar da criação inversa; página sem parâmetro traz o snippet de ordenação padrão; `/api/v1/site` devolve a galeria na mesma ordem; features do pacote ordenadas por `sort_order`), **banco real intacto** (users 2, packages 3, gallery 9, videos 3); HTTP: Galeria → 200 com o snippet `initialParams.set('sort_by', 'sort_order')` e API → 200 com galeria/pacotes/features na ordem do admin.

### Tarefa 139 — Vídeos: URL do YouTube ou upload, dropzone de foto/vídeo e reorder por arrastar
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "em videos, pode colocar url do youtube ou fazer upload do video"; refinamentos: "coloque um arrastar video ou clicar para upar ficar mais bonito", "na hora de colocar foto tbm", "a ordenação pode ser feita arrastando a posição, sem colocar o valor em campo ordem" e "coloque ordenação de tabelas usando do próprio tyro".
- **Implementado:** branch `feature/videos-upload-youtube`. **Upload de vídeo:** migration `add_video_file_to_videos_table` (coluna nullable, aplicada no banco local) + `video_file` no fillable; no recurso Vídeos, `src` virou URL do YouTube/Vimeo `nullable|url` e novo campo `video_file` (`file`, MP4/WebM até 100 MB, fora da lista) com `help_text` orientando o Tipo `self`; `VideoResource` devolve `src`/`type` efetivos do upload (`Storage::disk('public')->url`, tipo `self`) quando há arquivo, mantendo URL/tipo originais caso contrário; `storage:link` criado localmente. No `saving` da trait de cache, `src` vazio com upload recebe o caminho do arquivo (a coluna `src` é NOT NULL — descoberto pelo teste, que expôs a mensagem mascarada do controller do pacote). **Dropzone foto/vídeo:** nos overrides de criar/editar, todo campo `file` vira área tracejada arrastar-ou-clicar (`accept` por tipo: `image/*` ou `video/mp4,video/webm`), com nome do arquivo selecionado/arrastado, validação do tipo no drop via `DataTransfer` e leitura atual no editar; CSS com variáveis do tema e foco visível. **Reorder por arrastar:** `sort_order` com `hide_in_index` + `hide_in_form` (sem campo Ordem em lugar nenhum); alça ⠿ por linha no índice (mouse ou setas ↑↓ do teclado) persiste via `POST /dashboard/resources/{resource}/reorder` (transação que renumera preservando os slots dos itens não arrastados; autorização pelas roles da config) e recarrega com `sort_by=sort_order&sort_dir=asc`. **Site:** modal usa `<video controls autoplay playsInline poster>` para `type=self` e iframe para YouTube/Vimeo, com guarda para vídeo sem fonte.
- **Validação:** Pint ✅; `view:cache` ✅ (sem cache de config — trava da T137 ativa); testes combinados `VideosUploadTest|ResourceTablesTest` → ✅ 8 testes / 40 assertions (YouTube preservado; upload fake grava em `storage` e a API devolve `self` + URL `/storage/uploads/`; dropzone no formulário; reorder c/a/b → 1/2/3 sem campo Ordem no criar; recurso inexistente → 404) **com o banco real intacto** (users 2, videos 3, gallery 9); `npm run build` ✅ (49 módulos); HTTP: form de Vídeos → 200 com dropzone `accept="video/mp4,video/webm"` e arquivo em `/storage/uploads/` servido como `video/mp4`. **Produção:** subir migration (rodar `php artisan migrate`), config, model/trait, `VideoResource`, controller/rota de reorder, overrides (index/create/edit/styles), frontend buildado e rodar `php artisan storage:link` (vídeos enviados ficam em `storage/app/public/uploads/`; respeitar o limite de upload do PHP/hospedagem).

### Tarefa 140 — Tipo `self` automático no upload e correção do arrastar para reordenar
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "quando fazer upload do video Tipo Select Tipo Se enviou o arquivo de vídeo, escolha self. o tipo seleciona automaticamente, em arrastar a coluna não está funcionando para mudar de posição", reforçando: "a ordenação pode ser feita arrastando a posição, sem colocar o valor em campo ordem".
- **Diagnóstico:** (1) o Tipo era manual — o upload não ajustava o select (só a API forçava `self`); (2) o arrastar estava morto por um bug de JS introduzido na T139: a condição chamava `reorderRowsCount(...)` antes da declaração da função (que estava dentro do bloco do `if`), quebrando o handler inteiro da página — nem drag, nem dropdown registravam.
- **Implementado:** branch `feature/corrigir-drag-auto-self`; condição do reorder simplificada para `reorderRowEls.length` e alça acionada por `pointerdown`; nos formulários de criar/editar, o JS da dropzone agora ajusta o Tipo automaticamente — arquivo escolhido/arrastado (ou já existente ao editar) em `video_file` → `self`, e URL com `youtube.com`/`youtu.be` ou `vimeo.com` no campo `src` → `youtube`/`vimeo`; textos de ajuda do recurso Vídeos atualizados ("É ajustado automaticamente").
- **Validação:** Pint ✅; `view:cache` ✅ (sem cache de config); `VideosUploadTest|ResourceTablesTest` → ✅ 8 testes / 45 assertions (inclui regressões: ausência de `reorderRowsCount` e presença de `reorderRowEls.length` + fiação `typeSelect.value = 'self'`), **banco real intacto** (users 2, videos 3, gallery 9); HTTP: Galeria → 200 com alças `.drag-handle`, form de Vídeos → 200 com `typeSelect.value = 'self'` no script servido.

### Tarefa 149 — Configurações do Site em página única (sem tabela) + link da sidebar
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "a página configurações do site é única, com os campos que podem ser editados"; "eu quero que a página esteja na rota `dashboard/resources/site_settings` … refaça o front end do index.blade deixando ela sem tabela, apenas os campos necessários"; "só falta ir no menu da sidebar 'Configurações do Site' e trocar a url" e "melhorar o design".
- **Implementado:** branch `feature/configuracoes-site-pagina-unica`. **Página única do app** em `/admin/site-settings` (GET formulário + PUT salvar): `SiteSettingsController` com autorização espelhando a config do recurso Tyro (`tyroRoleSlugs` × roles `admin/manager/editor`, 403 em outros papéis), validação server-side (WhatsApp só dígitos, e-mail RFC, máximos por campo) e upsert key/value no `site_settings` (a trait do model invalida o cache da API sozinha). **View** `admin.site-settings.index` sobre o design system do Tyro (cards `card/card-body`, `form-group/form-label/form-input/form-textarea/form-hint/form-error`, `btn btn-primary`, tokens `--foreground/--muted-foreground`): painel "Topo do site" (título + texto de apoio) e painel "Contato" (WhatsApp, mensagem, e-mail), barra de salvamento com nota, botão vira "Salvando…" e desabilita no envio, guarda `beforeunload` para alterações não salvas, layout mobile (botão full-width ≤640px). Sucesso/erros globais aparecem pelo partial de flash do próprio layout. **Sidebar:** overrides publicados de `admin-sidebar` e `user-sidebar` agora apontam "Configurações do Site" para `admin.site-settings.index` (estado ativo via `request()->routeIs`), mantendo os demais recursos no CRUD padrão do Tyro. **URL legada:** middleware `RedirectLegacySiteSettings` (grupo `web`) redireciona GETs de `*/dashboard/resources/site_settings` para a página nova — necessário porque a rota curinga do Tyro é registrada antes das rotas do app. **Limpeza:** removidos os experimentos mortos (`@include` no override de `resources/index`, pasta `resources/site_settings/` de views e `routes.txt`).
- **Validação:** `php -l` ✅ em controller/middleware/rotas/bootstrap/teste; `route:list --name=site-settings` ✅; `view:cache` ✅; `SiteSettingsPageTest` → ✅ 7 testes / 22 assertions (guest → login; editor vê os 5 campos sem `<table>`; salva tudo; WhatsApp não numérico → erro no campo; papel sem acesso → 403; admin → 200; URL legada → redirect); suíte completa → ✅ 34 testes / 148 assertions **com o banco real intacto** (users 2, settings 5, packages 3, videos 3).

### Tarefa 150 — Upload de vídeo do hero em Configurações do Site + React buscando o vídeo do banco
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "no hero já tem um video, após concluir a tarefa de poder upar video, adicione ele e faça o get no react no site já buscando o video que está cadastrado no banco" (repedido após cancelamento anterior; regra confirmada: "o que estiver marcado como tarefa concluída não é pra fazer").
- **Implementado:** branch `feature/configuracoes-site-pagina-unica`. **Admin:** bloco "Vídeo do hero" no painel "Topo do site" da página única — dropzone arrastar-ou-clicar (mesmo padrão T139: `upload-dropzone`, MP4/WebM até 100 MB), vídeo atual com miniatura + nome do arquivo e checkbox "Remover vídeo (o hero volta ao vídeo padrão)"; `SiteSettingsController` grava o upload no disco `public`, pasta `uploads/` (config `tyro-dashboard.uploads.*`), apaga o arquivo anterior ao substituir/remover e guarda o caminho na chave `hero_video` de `site_settings`; `update()` passou a gravar **apenas campos presentes no request** (PUT parcial não apaga os demais — falha exposta por teste real); `SiteSetting::invalidateCache()` agora também limpa `api.site` (texto/vídeo valem na hora na landing, sem esperar o cache de 1h). **API:** `/api/v1/site` passou a incluir `hero_title`, `hero_lead` e `hero_video` — antes só devolvia as 3 chaves de contato, e por isso o texto do hero parecia "fixo" no site. **Site:** `SiteContext` repassa `hero_video`; `Hero.jsx` usa `src=/storage/<caminho>` quando há vídeo cadastrado e mantém `./videos/hero.mp4` como padrão; Vite passa a fazer proxy de `/storage` em dev (produção é same-origin). **Middleware:** `RedirectLegacySiteSettings` movido do grupo `web` para **global** — no grupo ele rodava depois do `auth` do pacote e o guest caía direto no `/login` sem o redirect da URL legada (verificado via HTTP real).
- **Validação:** Pint ✅; `php -l` ✅; `view:cache` ✅; `SiteSettingsPageTest` → ✅ 14 testes / 53 assertions (dropzone na página; upload grava arquivo + chave; upload novo apaga o anterior; checkbox de remoção apaga arquivo e chave; `txt` no campo de vídeo → erro; PUT parcial não apaga os demais; API expõe as chaves do hero); suíte completa → ✅ 41 testes / 179 assertions; `npm run build` ✅ (49 módulos); **banco real restaurado e conferido byte a byte** após teste real ter apagado os valores antes do guard (users 2, packages 3, videos 3, gallery 9, settings com os 5 valores originais); HTTP real como editor: página 200 com dropzone, upload real do `hero.mp4` (4.118.562 bytes, idêntico no storage) servido em `/storage/uploads/...` como `200 video/mp4`, API devolvendo `hero_video`, remoção apagando o arquivo; URL legada `dashboard/resources/site_settings` → `302 /admin/site-settings`.
- **Correção pós-merge (405):** o formulário via `method="POST"` sem `@method('PUT')` — o navegador enviava POST puro e a rota (GET/PUT) devolvia `MethodNotAllowedHttpException` ao clicar em "Salvar alterações" (testes e cURL não pegaram porque enviavam `_method=PUT` explícito). Corrigido com `@method('PUT')` no form + 2 regressões (campo oculto `name="_method" value="PUT"` no HTML servido; POST estilo navegador com spoof salvando). HTTP real: form com `_method=PUT` → `302` de sucesso; suíte → ✅ 43 testes / 184 assertions; banco conferido intacto.
- **Refinamento (pedido do cliente):** "em vez de 'Remover vídeo…' com checkbox coloque um botão 'deletar' em vermelho que fica melhor" — checkbox substituído por botão **Deletar vídeo** vermelho (`btn btn-destructive btn-sm` do design system do Tyro, ícone de lixeira e `confirm()` como nos demais excludes do painel; submit nomeado `hero_video_remove=1`, então o "Salvar alterações" continua intacto); mensagens de sucesso diferenciadas ("Alterações salvas. Vídeo do hero atualizado." / "…removido."). Validação: `SiteSettingsPageTest` → ✅ 17 testes / 65 assertions (inclui "botão em vez de checkbox" na página e as duas mensagens); suíte → ✅ 44 testes / 191 assertions; Pint ✅; HTTP real: página do editor 200 com o botão + dropzone, vídeo enviado pelo próprio cliente servido em `/storage/...` (`200 video/mp4`) e resolvido **pelo proxy `/storage` do Vite em dev** (`5173` → `200`), API devolvendo `hero_video`. Obs. de ambiente: o 504 "Outdated Request" no `5173` foi o dev server prendendo após a mudança do `vite.config.js` (proxy) — reiniciado com `npm.cmd run dev` (PowerShell bloqueia `npm.ps1` pela execution policy).

### Tarefa 151 — Spinner de loading em todos os botões "Salvando…"
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "em todos os botões 'salvando...' coloque um loading".
- **Implementado:** CSS `.btn.loading` + `.btn.loading::after` (spinner circular usando o keyframe `spin` que já existia no `partials/styles.blade.php` publicado; respeita `prefers-reduced-motion` desligando a animação) — mesmo padrão visual do "Enviando..." do login (`tyro-login`). O JS dos formulários de criar/editar dos recursos Tyro (T143) **já** aplicava a classe `loading` no submit, então o spinner passou a aparecer nelas automaticamente; o JS das Configurações do Site também passou a aplicar a classe (antes só trocava o texto). Botões das páginas legadas `admin/videos` não foram tocados: são órfãs (nenhum link no painel aponta para `admin.videos.*`; usam Tailwind CDN) e o CRUD de Vídeos em uso é o recurso Tyro.
- **Validação:** `SiteSettingsPageTest` → ✅ 18 testes / 68 assertions (nova regressão: a página servida contém `.btn.loading::after` e `classList.add('loading')`); suíte completa → ✅ 45 testes / 194 assertions; `view:clear` ✅.

### Tarefa 152 — Capa automática nos vídeos (frame capturado no navegador)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "em videos quando adicionar um novo video deve criar uma capa, assim no aditar caso o usuario troc[ar o vídeo]". Restrição de ambiente: sem ffmpeg no servidor (confirmado na T148), então o frame é capturado **no navegador** (canvas) e enviado ao servidor.
- **Implementado:** endpoint `POST /admin/videos/cover` (`VideoCoverController`, auth + roles do recurso Vídeos da config Tyro) que recebe a imagem (JPEG/PNG/WebP até 5 MB), grava em `uploads/` no disco público e devolve `{path, url}`; só apaga a capa anterior quando ela é auto-gerada (`/storage/uploads/...`) — capas manuais (`./images/...`) nunca são tocadas. Nos formulários de criar/editar dos recursos (overrides), um script captura um frame do vídeo escolhido/arrastado (`URL.createObjectURL` + `<video>` + canvas, JPEG 0.85), faz o upload e preenche o campo Capa com a URL, com preview, status ("Gerando capa…"/"Capa gerada…"/falha → preencher manualmente) e **guarda de corrida**: o submit AJAX (T143) é bloqueado enquanto a capa está pendente (`window.__videoCoverPending`) — sem isso, salvar rápido gravava vídeo sem capa (aconteceu de verdade com o vídeo "meu video" do cliente, criado com `cover` null). No editar, quando o vídeo atual tem arquivo (`src` = `uploads/...`) e a capa está vazia, aparece o botão **"Gerar capa do vídeo atual"** (baixa o arquivo, captura o frame e envia pelo mesmo fluxo). Drop programático (DataTransfer não dispara `change`) cobre escutando o `drop` da dropzone.
- **Validação:** Pint ✅; `php -l` ✅; `VideoCoverCaptureTest` → ✅ 7 testes / 21 assertions (guest 401; editor salva frame com `path` em `uploads/` e `url` em `/storage/`; troca apaga a capa anterior auto-gerada; capa manual jamais apagada; `txt` → 422 no campo; papel sem acesso → 403; formulários de criar/editar contêm o wiring — `admin\/videos\/cover`, `handleVideoFile`, `captureFrame`, `__videoCoverPending`, `data-cover-status` e "Gerar capa do vídeo atual"); suíte completa → ✅ 52 testes / 215 assertions; HTTP real como editor: página de criar Vídeos 200 com o wiring e endpoint recebendo JPEG real → `200 {"path":"uploads/…jpg","url":"…/storage/uploads/…jpg"}` (artefato de teste apagado; os 2 MP4 em `uploads/` são do próprio cliente e foram preservados); banco real sem escrita de teste (tests em sqlite `:memory:`).

### Tarefa 153 — Coluna "Ativo" com labels verde/amarelo em vez do valor cru
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "ativo 1 'ativo' … inativo … coloque label nas tabelas em vez de 1 ou 2, label verde e amarelo".
- **Diagnóstico:** o ramo de badges do `resources/index` só respondia a `type === 'boolean'`, mas na config do Tyro os campos booleanos (`is_active`, `is_main`) são `type => 'checkbox'` — caíam no ramo genérico e exibiam o valor cru ("1"/vazio). Os testes da T141 eram **falsos positivos**: `assertSee('badge-success')`/`'Não'` casavam com regras/comentários do CSS publicado, não com badges reais.
- **Implementado:** ramo de badge passa a cobrir `checkbox` sem relationship; na coluna rotulada "Ativo" os rótulos são **Ativo** (verde `badge-success`) / **Inativo** (amarelo `badge-warning`); demais colunas booleanas ("Vídeo Principal") mantêm Sim/Não. Teste atualizado para assinar o markup real (`badge-success">Ativo<`).
- **Validação:** `ResourceTablesTest` → ✅ 7 testes / 36 assertions (agora com asserções de markup real); HTTP real como editor: Galeria → 200 com **9 badges reais** `<span class="badge badge-success">Ativo</span>` (antes exibia "1" cru); suíte completa → ✅ 52 testes / 214 assertions.

### Tarefa 154 — Vídeos no site: carrossel no desktop quando passarem de 3
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "no site em Vídeos se tiver mais de 3 colunas no desktop ou tablet cria um carrossel igual como fica no mobile".
- **Contexto:** mobile/tablet (<1024px) já era carrossel horizontal com scroll-snap (T85); desktop (≥1024px) era grid fixo de 3 colunas — com 4+ vídeos quebrava em segunda fileira.
- **Implementado:** `Videos.jsx` aplica a classe `videos-grid--carousel` quando `videos.length > 3` (até 3 mantém o grid); em `src/index.css`, `.videos-grid--carousel` replica exatamente as regras do carrossel mobile (flex, `overflow-x: auto`, `scroll-snap-type: x mandatory`, scrollbar escondida, `overscroll-behavior-inline: contain`, cartões `flex: 0 0 auto` com snap no início) e no desktop (`min-width: 1024px`) define a largura do cartão como `calc((100% - 3rem) / 3)` — 3 cartões por vez e o resto rola; `prefers-reduced-motion` cobre a nova classe (`scroll-behavior: auto`). Sem JS novo de navegação — igual ao mobile (swipe/trackpad), conforme pedido.
- **Validação:** `Videos.test.jsx` (novo, padrão `vi.hoisted` + mock do `SiteContext` como no `Plans.test.jsx`) → ✅ 3 testes: até 3 vídeos = `videos-grid` puro; 4+ = `videos-grid videos-grid--carousel` com todos os cartões; sem vídeos = seção não renderiza. Suíte frontend → ✅ 3 arquivos / 6 testes (observação de ambiente: o pool `forks` em paralelo do vitest 5 no Node v25 morria com "Timeout waiting for worker to respond" **inclusive nos testes antigos** — `--no-file-parallelism` roda tudo verde; não é regressão do código). `npm run build` ✅ (8.88s; CSS 64.74 kB). Banco real com 4 vídeos (o cliente adicionou "meu video") → carrossel já ativo no desktop; screenshot headless indisponível (sem puppeteer/playwright no projeto) — conferir visualmente em `localhost:5173` em 1440px e 390px.

### Tarefa 155 — Correção: cache `api.site` não invalidava conteúdo novo
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "tenho 4 videos cadastrados no banco no site só aparece 3 em 'videos'".
- **Diagnóstico:** a API já devolvia os 4 vídeos (confirmado direto e via proxy do Vite em 5173) — o sintoma visível era o carrossel da T154 mostrar 3 cartões sem seta/indicador (resolvido na T156). Mas existia um bug latente de verdade: os models com `InvalidatesApiCache` invalidavam só a chave própria (Video → `api.videos`), **nunca a `api.site`** — o payload agregado que a landing consome tem TTL de 1h, então vídeo/plano/foto novos só apareciam no site quando o cache expirasse.
- **Implementado:** os hooks `saved`/`deleted` da trait passam a executar `Cache::forget('api.site')` de forma central — cobre todos os models de conteúdo (Atrações, Cardápio, Galeria, Planos, Depoimentos, FAQs, Configurações, Vídeos).
- **Validação:** `VideosUploadTest` → ✅ 4/4 (novo: salvar e excluir vídeo invalidam `api.site`); suíte backend completa → ✅ 53 testes / 216 assertions.

### Tarefa 156 — Setas no carrossel de vídeos quando passarem de 3
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "quando aparecer 4 é para ter um carrossel com setas".
- **Implementado:** com o carrossel ativo (`videos.length > 3`), `Videos.jsx` renderiza duas setas (`.videos-seta--prev/--next`, `aria-label` "Mostrar vídeos anteriores/próximos vídeos") que rolam um cartão por clique (`scrollBy` com largura do cartão + gap de 24px; `prefers-reduced-motion` → `behavior: auto`). CSS replica o vocabulário das setas do cardápio (círculo `var(--ink)`, ícone branco stroke 2.4, hover `var(--green-dark)` + scale 1.08, menores ≤420px). Com ≤3 vídeos: sem wrapper nem setas (grid igual antes).
- **Validação:** `Videos.test.jsx` → ✅ 5 testes (grid ≤3; carrossel 4+; setas com aria-labels presentes no 4+; sem setas/wrapper no ≤3; vazio não renderiza). Suíte frontend → ✅ 3 arquivos / 8 testes; `npm run build` ✅ (6.57s; CSS 65.52 kB). HTTP real: proxy 5173 devolvendo 4 vídeos no payload.

### Tarefa 162 — Carrossel de 1 slide por página na seção Planos no mobile
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "em plano no mobile está um plano em baixo do outro e repetindo o 'basico'". Queria 1 slide por página no carrossel mobile, mantendo a grade de 3 colunas no desktop.
- **Implementado:** `Plans.jsx` reescrito: extração de `planCard` e adição de estado `carouselIndex` com navegação ‹ › e paginação "1 de 3"; carrossel `.plans-carousel` com viewport `.plans-viewport` (botões dentro dele), slides de 100% da largura (1 card por tela) e track com `transform: translateX(-carouselIndex * 100%)`; `Plans.test.jsx` atualizado (pacotes aparecem 2×: grade + carrossel; 3 slides; paginação "1 de 3"; seta anterior desabilitada no índice 0).
- **Validação:** `npm run build` passou (49 módulos; CSS 67,78 kB; JS 271,45 kB). Testes frontend não executados neste ambiente (vitest indisponível).

### Tarefa 163 — Preço do Básico aparecendo "R$ 0,00" no site e normalização de `prices` no admin
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "só no front do site aparece '0,00' no básico". Também relatou antes que editar o plano no admin gravava `prices` com barras (`"{\"30\": 1699, ...}"`).
- **Diagnóstico:** o banco estava correto nos 3 planos, mas o cache `api.site` (TTL 1h) ainda guardava o Básico com JSON duplo-encoded. A API devolvia `prices` como string; no Básico o `JSON.parse` do front resultava em string (não objeto) → `prices[30]` undefined → `formatPrice(null)` = "R$ 0,00". A causa do duplo-encode no admin era o acessor `getPricesAttribute()` (que sobrescreve o cast `array` e retorna string) combinado com o cast `array` ao gravar a string vinda do formulário (JSON re-codificado).
- **Implementado:** `Package` ganhou mutator `setPricesAttribute()` (decodifica string JSON antes de gravar, gravando JSON válido) e acessor/`pricesArray()` normalizam codificações duplas legadas; `SiteController`, `PackageController` e `PackageResource` passam a usar `pricesArray()` (corrige também o campo `price`); `src/lib/SiteContext.jsx` aceita `prices` como objeto ou string (até 3 níveis). Cache `api.site` limpo (`php artisan cache:forget api.site`).
- **Validação:** `php -l` ✅ nos arquivos alterados; Pint ✅; `UpdatePackageTest` → ✅ 3 testes / 8 assertions (novos: editar com string JSON grava JSON válido; leitura de duplo-encoded normaliza); `npm run build` ✅ (JS 272,08 kB); API real `/api/v1/site` → ✅ Básico `{"30":1699,...}` / `price=1699`, Intermediário e Premium corretos.

### Tarefa 164 — Gastronomia no layout do print `buffet_mobile.png` (mobile e desktop)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "quero que em gastronomia no mobile fique daquele jeito igual ao print buffet_mobile.png... use as cores do site e mantenha os textos, nada de texto em inglês"; depois "altere no desktop também, deixando semelhante ao mobile"; em seguida "cardapio-painel ainda ficou solto no site pode remover" e "faltou o título 'Gastronomia' como toda seção tem".
- **Implementado:**
  - `src/components/Cardapio.jsx`: eyebrow "Gastronomia" movido para fora do hero, logo acima dele (mesmo padrão das demais seções); novo wrapper `.cardapio-hero` em volta de palco, lead e links; título quebrado em 3 linhas (`.cardapio-linha`: "Um buffet" / "que faz" / "a festa"); carrossel circular de itens e setas removidos (a barra de categorias passou a ser a navegação, com foto do item selecionado no fundo do hero); **painel de detalhes (`cardapio-painel`) removido** do JSX (versão real e skeleton), junto com estado de abas, refs, `inclusos` e import `useRef`; skeleton ajustado à nova estrutura.
  - `src/index.css`: `.cardapio-grid` vira coluna única; `.cardapio-hero` (foto do item em cover via `.cardapio-circulo` absoluto, overlay com degradês de `--ink`, título display branco em 3 linhas, lead claro, links em pílula — "Ver pacotes" branco/`--ink` e "Chamar no WhatsApp" contorno branco); `.cardapio-categorias` vira barra inferior branca colada ao hero, fechando o bloco (ícone acima do rótulo, ativo com `color-mix` do `--accent`, cantos 2rem embaixo no desktop); CSS do painel/abas/nota/tags/pacote/ações e keyframe `cardapio-entra` removidos; só tokens de cor do site.
  - Desktop (≥720px): hero como card arredondado (2rem no topo / 2rem na base da barra) dentro do `.container`; mobile (<720px): hero e barra full-bleed (largura total da viewport) com `min-height`, paddings próprios e `env(safe-area-inset-bottom)`.
  - Acessibilidade mantida: `aria-label`/`aria-current` nas categorias, região `aria-live` do item selecionado, `:focus-visible` global, `prefers-reduced-motion` desligando animação/transições.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 62,72 kB · JS 266,46 kB). Conferência visual (1440px e 390px) pendente de abrir no navegador com Ctrl+F5.

### Tarefa 165 — Sombra do card anterior vazando no carrossel de Planos no mobile
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "veja o print plan1.png que em mobile está aparecendo uma parte do plano anterior" — no slide 2 de 3 (Intermediário) aparecia uma faixa escura à esquerda, embaixo do card.
- **Diagnóstico:** a faixa é a `box-shadow: 10px 12px 0` do card do slide anterior (Básico, que tem 7 itens e é ~90px mais alto que o Intermediário, com 3). Os slides são flex items sem clip horizontal; a sombra do slide 1 entrava ~10px no slide 2 e ficava visível na área transparente abaixo do card mais curto.
- **Correção:** `.plans-carousel .plans-slide` ganhou `overflow-x: clip; overflow-y: visible` — cada slide recorta o conteúdo/sombra na horizontal (a sombra do slide vizinho não entra), mantendo a sombra vertical do próprio card visível.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 62,75 kB · JS 266,46 kB). Conferência visual no mobile (390px) pendente com Ctrl+F5.

### Tarefa 166 — Setas mais bonitas no carrossel de Planos (mobile)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "melhore as setinha para ficar mais bonito".
- **Implementado:**
  - `src/components/Plans.jsx`: as setas saíram de dentro do `.plans-viewport` (onde eram glifos `‹`/`›` sobrepostos ao card, sem fundo) e viraram uma linha `.plans-nav` abaixo do card: botão circular (SVG chevron) — contador "X de 3" — botão circular. `type="button"` explícito; `aria-label` mantidos ("Pacote anterior" / "Próximo pacote").
  - `src/index.css`: removidas as regras de `.plans-carousel .carousel-btn`; novos `.plans-carousel .plans-nav` (flex centralizado, gap 1rem) e `.plans-seta` (círculo 2.75rem `--ink` com ícone branco stroke 2.4, shadow leve, hover `--green-dark` + scale 1.08, active 0.96, disabled opacity 0.35 sem sombra); `.carousel-pagination` com `min-width` e negrito; `prefers-reduced-motion` desliga a transição da seta. Mesmo vocabulário visual das setas de vídeos (T156).
- **Validação:** `npm run build` ✅ (49 módulos · CSS 63,23 kB · JS 266,73 kB). Testes do vitest seguem travando por timeout de workers no ambiente (`--pool=threads` também); os seletores dos testes (`aria-label`/texto) não mudaram. Conferência visual no mobile (390px) pendente com Ctrl+F5.

### Tarefa 167 — Seção Cardápio no layout do print `cardapio.png` (carrossel de cards)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "deixe a seção cardápio como cardapio.png mantendo os textos e cores do site". O print mostra uma fileira horizontal de cards (foto no topo em painel colorido arredondado com selo em pílula, título, subtítulo, linha inferior com texto + botão circular "+" à direita) e setas circulares brancas nas laterais, sobre fundo creme.
- **Implementado:**
  - `src/components/Cardapio.jsx` reescrito: cabeçalho `.cardapio-topo` com `.section-head` padrão (eyebrow "Gastronomia", h2 "Um buffet que faz a festa", lead original) e CTAs `.btn btn-gold` "Ver pacotes" + `.btn btn-outline` "Chamar no WhatsApp" (ícones SVG mantidos; link de WhatsApp com `contact.whatsappMessage`). Abaixo, `.cardapio-carrossel` com setas circulares (`aria-label` "Item anterior"/"Próximo item") e `.cardapio-trilho` (scroll-snap horizontal, `region`/`aria-roledescription="carrossel"`, `tabIndex=0`). Cada `.cardapio-card` (um por item da API): foto 4:3 em `.cardapio-card-foto` com fundo `color-mix` do `--accent` do item, selo em pílula = `tags[0]` ("Feito na hora", "Servido à vontade"…), nome completo, descrição (line-clamp 2), rodapé com `tags[1]` ("Incluso nos 3 pacotes") e botão circular com ícone WhatsApp (link por item). Estado de setas atualizado no scroll/resize (`useEffect` + listeners) e rolagem por card via `scrollBy` respeitando `prefers-reduced-motion`. Skeleton atualizado à nova estrutura (4 cards).
  - `src/index.css`: bloco do Cardápio substituído — removidos hero, círculo/overlay, título display, barra de categorias, keyframes e regras mortas `.cardaio-grid.skeleton`; novos `.cardapio-topo`, `.cardapio-links`, `.cardapio-carrossel`, `.cardapio-trilho`, `.cardapio-card` (+ `-foto`, `-img`, `-selo`, `-corpo`, `-nome`, `-sub`, `-rodape`, `-nota`, `-mais`), `.cardapio-seta` (branca com borda, hover ink, disabled `opacity: 0`); mobile: carrossel full-bleed (`calc(100% + 2.5rem)`), cards `min(72vw, 16.5rem)`, CTAs em coluna, setas dentro das bordas; `prefers-reduced-motion` desliga transições/hover; só tokens do site.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 60,54 kB · JS 267,52 kB). Conferência visual (1440px e 390px) pendente com Ctrl+F5.

### Tarefa 168 — Cardápio: grade no desktop, carrossel só no mobile
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "agora ajeite no mobile, transformando em carrossel quando estiver no mobile".
- **Implementado (só CSS, `src/index.css`):**
  - Desktop (base): `.cardapio-trilho` vira grade `repeat(auto-fit, minmax(11rem, 1fr))` com todos os cards visíveis na linha (como no print), sem overflow/scroll-snap; `.cardapio-seta { display: none }` (setas saem do layout e da árvore de acessibilidade no desktop).
  - Mobile (`max-width: 719px`): `.cardapio-trilho` volta a ser carrossel horizontal full-bleed com `overflow-x: auto`, `scroll-snap-type: x mandatory`, `scroll-padding-inline: 1.25rem`, scrollbar oculta; cards `flex: 0 0 min(74vw, 17rem)` (próximo card aparecendo ~25%); `.cardapio-seta { display: grid }` com 2.4rem dentro das bordas.
  - `prefers-reduced-motion` mantém transições desligadas.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 60,56 kB · JS 267,51 kB). Conferência visual (1440px e 390px) pendente com Ctrl+F5.

### Tarefa 169 — Cardápio mobile: 1 card por página e fim do overflow horizontal
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "veja como aparece para mim no mobile cardapiobug.png não está um carrosel e tem que ser 1 por página". No print (283×453) o lead e os botões aparecem cortados à direita, as setas somem fora da tela e os cards ficam lado a lado sem rolagem de carrossel.
- **Diagnóstico:** `.cardapio-grid` é grid de coluna implícita `auto`; o min-content de `.cardapio-carrossel`/`.cardapio-trilho` (flex com 5 cards) é maior que o `.container`, então o grid inteiro crescia além da viewport — todo o conteúdo ficava mais largo que a tela e o trilho não se comportava como carrossel.
- **Correção:**
  - `src/index.css`: `.cardapio-grid { grid-template-columns: minmax(0, 1fr) }` e `.cardapio-carrossel { min-width: 0 }` (impedem o grid de expandir pelo min-content); no mobile `.cardapio-card { flex: 0 0 100%; min-width: 0 }` — 1 card por página ocupando a largura útil do container (com os gutters de 1.25rem do trilho); `.cardapio-seta` verticalmente recentralizada (`top: calc(50% - 1.1rem)`) por causa do contador; novo `.cardapio-paginacao` (oculto no desktop, visível no mobile, centralizado, 0.85rem/800 `--ink-soft`).
  - `src/components/Cardapio.jsx`: estado `indiceAtivo` calculado em `atualizarSetas` (`Math.round(scrollLeft / (largura do card + gap))`, com clamp a `0..total-1`) e contador `<div className="cardapio-paginacao" aria-live="polite">{indiceAtivo + 1} de {CARDAPIO_ITENS.length}</div>` dentro de `.cardapio-carrossel`.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 60,80 kB · JS 267,89 kB). Conferência visual no mobile (390px/280px) pendente com Ctrl+F5.

### Tarefa 170 — Vídeos mobile: seta da esquerda igual à da direita (simétricas nas bordas do card)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "em video as setas tem que estarem do mesmo jeito a da esquerda tem que ficar igual a seta da direita no mobile" e, após a primeira tentativa, "era pra deixar a seta da esquerda igual da direita não ao contrário".
- **Diagnóstico:** no carrossel de vídeos no mobile o card tinha largura `min(85vw, 24rem)` (sobrando ~15px à direita dentro da área do carrossel): a seta direita (`right: 0.5rem`) cruzava a borda direita do card (6,5px para fora), enquanto a seta esquerda (`left: 0.5rem`) ficava inteiramente dentro do card. A primeira tentativa igualou as duas por dentro (movendo a direita para dentro do card) — o inverso do pedido.
- **Implementado:**
  - `src/index.css`: novo bloco `@media (max-width: 719px)` — `.videos-grid--carousel` full-bleed (`width: calc(100% + 2.5rem); margin-inline: -1.25rem; padding: 0.5rem 1.25rem 0.9rem; scroll-padding-inline: 1.25rem; gap: 0.85rem`), `.video-card` com `flex: 0 0 100%; width: 100%` (1 vídeo por página, largura útil do container, mesmo padrão do cardápio) e setas com `left: -0.4rem` / `right: -0.4rem` — as duas cruzam a borda do card na mesma medida (6px para fora de cada lado), simétricas.
  - `src/components/Videos.jsx`: `rolarCarrossel` passou a ler o `columnGap` computado (antes fixo em 24px) para o passo do `scrollBy` acompanhar o gap do breakpoint.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 61,10 kB · JS 267,94 kB). Conferido via CDP em 390×844 (`mobile: true`): `scrollWidth == innerWidth == 390`; setas em `x 14–52` e `338–376` (card em `20–370` → 6px de sobra para fora de cada lado); rolagem next/prev funcionando (scrollLeft 0 → 364 → 0).

### Tarefa 171 — Planos mobile: setas no meio do card e para fora do box (estilo vídeos)
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "coloque aquele tipo de seta no meio do conteudo do plano deixando mais para fora do box igual ficou em vídeos".
- **Implementado:**
  - `src/components/Plans.jsx`: novo wrapper `.plans-palco` em volta de `.plans-viewport` e das setas; as duas (`.plans-seta--prev`/`--next`, mesmos `aria-label` e `disabled`) saíram da linha `.plans-nav`, que agora contém só o contador `.carousel-pagination` ("X de 3").
  - `src/index.css`: `.plans-palco { position: relative }`; `.plans-seta` virou `position: absolute; top: 50%; transform: translateY(-50%); z-index: 2` com 2.4rem; `--prev { left: -1.2rem }` e `--next { right: -1.2rem }` — metade da seta fica para fora de cada borda do card (19px), no meio da altura do conteúdo; hover/active atualizados para manter o `translateY(-50%)`; `:disabled` continua visível e idêntica à outra seta (só sem cursor de clique), como nas setas de vídeos (sem o antigo `opacity: 0.35`).
- **Validação:** `npm run build` ✅ (49 módulos · CSS 61,29 kB · JS 267,98 kB). CDP em 390×844 (`mobile: true`): `scrollWidth == innerWidth == 390`; card em `x 20–370`, setas em `x 1–39` e `351–389` (19px para fora de cada lado, simétricas), centro vertical no meio do card (card 289–937, setas 594–632); contador "1 de 3" abaixo centralizado. Testes de `Plans.test.jsx` preservados (mesmos labels/disabled/contador).

### Tarefa 172 — Galeria: 2 fotos por página no carrossel mobile/tablet
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "galeria deixe 2 fotos por página".
- **Implementado:**
  - `src/components/Momentos.jsx`: `SLIDES` passou a agrupar as fotos de 2 em 2 (`i += 2` → 5 slides para 9 fotos: 2, 2, 2, 2, 1); o skeleton do mural foi ajustado para 2 lembranças por slide (`[...Array(2)]` × `[...Array(2)]`, `--i` = `slideIndex * 2 + i`).
  - `src/index.css` (bloco `@media (max-width: 1023px)`): `.lembranca` com `flex: 0 0 calc((100% - 1.5rem) / 2)` em vez de `flex: 1 1 0`, então cada foto ocupa metade da página (descontado o gap de 1.5rem) e a última foto sozinha não estica. No desktop (≥1024px) nada mudou: os slides seguem `display: contents` e o mural 3D continua mostrando todas as fotos.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 61,32 kB · JS 267,98 kB). CDP em 390×844 (`mobile: true`): `scrollWidth == innerWidth == 390`, sem overflow; `.mural-cena` com `scrollWidth 1918` (5 páginas de 382px + gaps) e slides com 2, 2, 2, 2, 1 fotos; quadros com ~181–184px (antes 1 foto ocupava a página inteira em 3 por slide).

### Tarefa 173 — Espaço mobile: card com foto de fundo, texto sobreposto e abas com miniaturas
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "na seção espaço deixe igual a imagem buffet_mobile.png mantendo cores do layout e texto, somente no mobile é para ficar assim". A referência mostra um card grande com foto de fundo, título/subtítulo/botão sobrepostos, indicadores (dots) dentro do card e uma barra de abas com miniatura abaixo.
- **Implementado (somente ≤900px; desktop inalterado):**
  - `src/components/Espaco.jsx`: nova faixa `.palco-abas` (visível só no mobile) com um botão `.palco-aba` por atração — miniatura (`SmartImage`) + nome (`--ponto` = cor accent da atração), `aria-label` e `aria-current` na aba ativa; `useEffect` que centraliza a aba ativa na faixa horizontal (sem rolar a página) respeitando `prefers-reduced-motion`. `palco-nav` (setas verticais) permanece para o desktop e fica oculta no mobile.
  - `src/index.css` (`@media (max-width: 900px)`, escopado em `.palco-slider:not(.skeleton)` para o skeleton manter o layout antigo): `.palco-slider` vira coluna flex com `min-height: clamp(27rem, 114vw, 34rem)`; `.palco-foto` vira camada de fundo absoluta com overlay em gradiente `--ink`; `.palco-painel` transparente com texto `--white`, contador, selo translúcido com `backdrop-filter` e CTA `btn-gold` convertido em pill branco com seta `→` (hover anima a seta); `.palco-texto` empurrado para a base; `.palco-pontos` viram dots brancos absolutos na base do card; `.palco-credito` sobe para abaixo do contador (continua visível); `.palco-abas` horizontal com scroll-snap e aba ativa em cartão branco com borda `--ink`, sombra e filete na cor da atração.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 65,43 kB · JS 268,88 kB). CDP mobile 390×844: `overflow 0`; cliques nas abas trocam foto/título/contador/selo (testado aba 3 e 6) e a faixa rola até a aba ativa (scrollLeft 0 → 43 → 176); abas com `display: flex`. Desktop 1440×900: abas `display: none`, setas `display: flex`, painel branco e sem overflow — layout anterior preservado.

### Tarefa 175 — Espaço mobile: foto limpa sem texto/botões/overlay por cima
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "tire o texto e os botões na imagens, sem background transparente por cima em espaço" — ajuste sobre a T173.
- **Implementado:** `src/index.css`, bloco `@media (max-width: 900px)` do palco: removidas todas as regras `:not(.skeleton)` que faziam o texto sobreposto, o overlay em gradiente (`--ink`), o CTA branco com seta, os dots absolutos sobre o card e o crédito no topo. A `.palco-foto` volta ao fluxo normal (`aspect-ratio: 4/3`, sem camada por cima), o `.palco-painel` volta ao fundo branco com contador/selo/título/descrição/CTA `btn-gold` originais e os `.palco-pontos` à barra horizontal entre foto e painel. Permanecem só as abas `.palco-abas` (miniaturas + nome, ativa em cartão branco) e as setas verticais `.palco-nav` ficam ocultas no mobile (as abas, os dots e o swipe navegam). No `prefers-reduced-motion` fica só `.palco-aba { transition: none }`.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 62,71 kB · JS 268,88 kB). CDP mobile 390×844: `scrollWidth == innerWidth == 390`; foto sem sobreposição (só o crédito CC BY no canto, como antes), painel branco abaixo e abas com miniaturas. Desktop 1440×900 inalterado.

### Tarefa 174 — Cardápio/Pacotes: seletor de convidados com melhor usabilidade
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "em cardapio deixa a aba de escolher convidados melhor, com usabilidade melhor use todas skill de design pra isso". O seletor é o `GuestsPicker` da seção "Cardápios / Nossos Pacotes" (o `eyebrow` da seção é "Cardápios"); antes era um bloco de pills com `flex-wrap` que quebrava em duas linhas desalinhadas no mobile e não mostrava o valor escolhido.
- **Implementado:**
  - `src/components/GuestsPicker.jsx`: mantidos `role="group"` + `aria-label="Selecionar número de convidados"` e os botões com `aria-pressed` (contrato de `Plans.test.jsx`). Novo cabeçalho `.guests-topo` com o rótulo "Convidados" e o valor atual em destaque (`<p className="guests-atual" aria-live="polite">` → "50 convidados", feedback imediato ao trocar). Os 4 tiers agora ficam dentro de um trilho `.guests-trilho` (controle segmentado), cada botão com `aria-label="{tier} convidados"`.
  - `src/index.css`: `.guests-picker` virou cartão branco com borda `--ink` (raio 22px, sombra curta), `max-width: 32rem`, centralizado; `.guests-trilho` em grid de 4 colunas iguais (`repeat(4, minmax(0, 1fr))`) com fundo `--mint` misturado ao branco e borda `--ink`; `.guests-pill` transparente com altura mínima 2.9rem (alvo ~71×46px em 390px, acima dos 44px recomendados), número em `--display`; ativo `[aria-pressed="true"]` em `--ink` com texto `--white` e sombra curta; hover só nos não selecionados; `:active` com leve escala; ajuste de fonte em `≤359px`; `prefers-reduced-motion` desliga a transição.
- **Validação:** build conjunto com a T176: `npm run build` ✅ (49 módulos · CSS 63,40 kB · JS 269,14 kB). CDP mobile 390×844: pills 71×46px em uma única linha (sem wrap), clique em 60 → valor "60 convidados" e 1º preço R$ 2.299,00; em 30 → "30 convidados" e R$ 1.699,00; `overflow 0`.

### Tarefa 176 — Espaço: remover `palco-texto-inner`
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "palco-texto-inner remova."
- **Implementado:** `src/components/Espaco.jsx`: removida a div `.palco-texto-inner` (com `key={item.id}`) — `h3` e `p` agora ficam direto dentro de `.palco-texto`. `src/index.css`: removidos `.palco-texto-inner { animation: palco-texto-in ... }`, o `@keyframes palco-texto-in` e a referência no bloco `prefers-reduced-motion`.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 63,40 kB · JS 269,14 kB); CDP mobile 390×844: painel com título/descrição intactos e sem animação de entrada; nenhuma ocorrência restante de `palco-texto-inner` no `src/`.

### Tarefa 177 — Espaço mobile: sem contador/texto, selo no topo da imagem e CTA full width
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "alguns ajustes em palco 1: remova palco-contador 2: <div class="palco-texto" ...> 3: coloque 'palco-selo' no topo da imagem" e depois "coloque um botão full width 'ver pacotes'". Confirmado por pergunta ao cliente: o `.palco-texto` (título + descrição) sai inteiro e os ajustes valem **somente no mobile**.
- **Implementado:** `src/index.css`, bloco `@media (max-width: 900px)` do palco: `.palco-contador` e `.palco-texto` com `display: none`; `.palco-topo` passa a `position: absolute; top: 0.85rem; left: 0.85rem; right: 0.85rem; z-index: 4; justify-content: flex-start; pointer-events: none` — o `.palco-selo` (pílula branca com bolinha accent) fica sobre o topo esquerdo da foto; `.palco-rodape .btn-gold { width: 100% }` para o CTA ocupar toda a largura do painel. Desktop (≥901px) mantém contador, selo no painel, título/descrição e botão como antes.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 63,55 kB · JS 269,14 kB). CDP mobile 390×844: sem contador e sem título/descrição no DOM visível, selo "PACOTE PREMIUM" sobre o topo da foto, botão "Ver pacotes" de ponta a ponta, `overflow 0`. Desktop 1440×900 conferido em screenshot: layout intacto.

### Tarefa 178 — Espaço mobile: títulos das miniaturas maiores
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "deixe os titulos na minuatura em espaço maiores".
- **Implementado:** `src/index.css` (mobile): `.palco-aba` com `width: 5.65rem` (antes 5.1rem) e `font-size: 0.8rem` (antes 0.68rem), `line-height: 1.2`; `.palco-aba-nome` com `-webkit-line-clamp: 3` (antes 2) para os nomes longos ("Salão com jogos de mesas", "Brinquedos infláveis") aparecerem por inteiro em vez de cortados com reticências.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 63,55 kB · JS 269,14 kB); CDP mobile 390×844: nomes completos em até 3 linhas, abas com ~90px de largura, `overflow 0`.

### Tarefa 179 — Espaço mobile: títulos das miniaturas ainda maiores
- **Status:** ✅ Concluída
- **Descrição:** Cliente repetiu o pedido: "deixe os titulos na minuatura em espaço maiores" — a T178 (0.68 → 0.8rem) ficou discreta, então o tamanho subiu de novo.
- **Implementado:** `src/index.css` (mobile): `.palco-aba` com `width: 6.4rem` (antes 5.65rem) e `font-size: 0.9rem` (antes 0.8rem), mantendo `font-weight: 700`, `line-height: 1.2` e `-webkit-line-clamp: 3` em `.palco-aba-nome`. Miniatura `.palco-aba-thumb` mantida em 3.1rem.
- **Validação:** `npm run build` ✅ (49 módulos · CSS 63,55 kB · JS 269,14 kB); CDP mobile 390×844: "Salão com jogos de mesas" em 3 linhas completas, "Piscina de bolinha" e "Cama elástica" em 2 linhas, abas ~102px de largura, `overflow 0`.

### Tarefa 180 — Galeria: foto "Torre de brinquedo" não aparecia em Momentos
- **Status:** ✅ Concluída
- **Descrição:** Cliente: "veja por que a imagem 'torre de brinquedo' não aparece em momentos. verifique tudo banco de dados etc, caminho da imagens".
- **Diagnóstico:**
  - Banco (`gallery_photos`, id 1): `image = images/momentos/yFCuNy0nseP2Rh5vviVb7CGSkoJM4XhldswvTKO1.jpg` (atualizado em 27/12 01:23 UTC). Esse arquivo **não existe** em `public/images/momentos/` nem em `admin/public/images/momentos/` — o site pedia a URL e recebia 404 (o Vite dev devolvia o `index.html` do fallback, então o `SmartImage` caía no placeholder).
  - O upload real estava em `admin/storage/app/public/uploads/yFCu...jpg` (disco `public` do Laravel; mesmo MD5 de `torre-de-brinquedo.jpeg`, 1.820.363 bytes). O Tyro Dashboard grava uploads com `Storage::disk('public')->store('uploads')` nesse diretório, mas o `setImageAttribute` do `GalleryPhoto` só procurava em `admin/public/uploads/`, falhava o `rename` e **mesmo assim** reescrevia o caminho no banco para `images/momentos/<hash>` — apontando para arquivo inexistente.
  - `InvalidatesApiCache` definia `booted()`, e `GalleryPhoto` também define `booted()` — a classe sobrescrevia o trait; os hooks `saved`/`deleted` de invalidação de cache não eram registrados, então a galeria também não limpava `api.site`/`api.gallery_photos` ao salvar.
- **Implementado:**
  - `admin/app/Models/GalleryPhoto.php`: `setImageAttribute` agora procura o upload em `public/uploads`, `storage/app/public/uploads` e no disco configurado do Tyro; move para `admin/public/images/momentos/` e **espelha** para a cópia do site (`public/images/momentos` no monorepo ou `../images/momentos` em produção) via `espelharNoFront()`. Só grava `images/momentos/<nome>` se o arquivo foi encontrado/colocado; senão mantém o valor original. O hook `saved` virou `garantirArquivoDaGaleria()` — recupera registros antigos pelo nome exato do arquivo (não pega mais "o upload mais recente" aleatório, que podia sequestrar capas de vídeo), e refaz o espelho do front quando o arquivo existe.
  - `admin/app/Models/Traits/InvalidatesApiCache.php`: `booted()` renomeado para `bootInvalidatesApiCache()` (convenção do Eloquent para traits em `bootTraits()`), voltando a invalidar `api.site`/`api.gallery_photos` em todos os models, inclusive o `GalleryPhoto`.
  - Dado corrigido no banco local (via model, com invalidação automática do cache): `gallery_photos` id 1 → `images/momentos/torre-de-brinquedo.jpeg` (arquivo versionado em `public/images/momentos/` e `admin/public/images/momentos/`). Em produção rodar: `UPDATE gallery_photos SET image = 'images/momentos/torre-de-brinquedo.jpeg' WHERE id = 1;` e limpar o cache.
- **Validação:** `vendor/bin/pint --dirty` ✅; `php -l` ✅ nos dois arquivos; teste de upload com arquivo temporário em `storage/app/public/uploads` → modelo devolveu `images/momentos/<nome>`, arquivo em `admin/public/images/momentos/` e `public/images/momentos/`, removido do storage (limpeza feita depois). API `/api/v1/gallery` e `/api/v1/site` → `Torre de brinquedo -> images/momentos/torre-de-brinquedo.jpeg`; HEAD 200 `image/jpeg` em `:8000` e no proxy `:5173`. CDP 390×844: foto da torre carregada (`naturalWidth 1080`) no primeiro slide da Galeria; cache `api.site`/`api.gallery_photos` invalidado no save.

---

## Próximas Tarefas (Backlog)
- [ ] Substituir as fotos de banco de imagens por fotos reais do salão (inclui o slider do Espaço e o cardápio)
- [ ] Integrar WhatsApp real (número placeholder em `src/data/site.js`)
- [x] Corrigir o CTA "Escolher pacote" dos planos: aponta para `#reservar`, seção removida na Tarefa 36 — deve ir para `#planos`/WhatsApp (feito na Tarefa 51)
- [ ] Remover classes Tailwind mortas no JSX (`Plans.jsx`, `Packages.jsx` etc.) — o projeto usa CSS semântico, não Tailwind
- [ ] Adicionar SEO (meta tags, Open Graph, sitemap)
- [ ] Implementar formulário de contato
- [ ] Testes unitários dos componentes
- [ ] Deploy em produção
- [x] Atualizar README (tokens de design, Cardápio/Momentos e estrutura) — feito na Tarefa 41
- [ ] Remover código morto (`Packages.jsx`, `Details.jsx`, `Gallery.jsx`) e o CSS órfão do Espaço antigo (`.gastro-grid`, `.gastro-photo`)
- [ ] Remover imagens não referenciadas em `public/images/` (`bebidas-*.jpg`, `gastronomia-*.jpg`, `espaco-*.jpg`, `espaco-hero-*.jpg`, `cardapio/carne.jpg`)
- [ ] Renomear as imagens do slider (`espaco/*.jpg`) para `.webp` e reduzir o peso (~1 MB no total)
- [x] Corrigir galeria do site: imagens não apareciam todas (posições 0/0 faziam sobrepor). Posições auto-preenchidas para existentes via migration e para novas via `creating` observer no modelo. Campos de posição ocultados do formulário admin. Label "Label" → "Título".