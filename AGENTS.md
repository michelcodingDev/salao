# AGENTS.md — Salão de Festas

## Contexto
Landing page em **React 19 + Vite** (CSS semântico, sem Tailwind). O `README.md` é a
visão geral técnica; o `tarefas.md` é o histórico operacional e a fila de trabalho.

## Protocolo de tarefas (obrigatório)
1. **Ler antes de agir:** abrir `README.md` e `tarefas.md` no início da sessão.
2. **Registrar toda solicitação:** cada nova tarefa do usuário entra no fim da **Fila Atual**
   do `tarefas.md` como `⬜ Pendente`, com descrição objetiva.
3. **Não interromper:** uma tarefa nova nunca pausa a que está em andamento.
4. **Executar em FIFO:** ao concluir a atual, marcar `✅ Concluída` com o resultado e
   assumir automaticamente a próxima `⬜` da fila (Fila → Backlog).
5. **Bloqueios não travam a fila:** itens que dependem do cliente (número do WhatsApp,
   fotos reais, deploy) ficam `⏸️ Bloqueada` e são pulados.
6. **Validar antes de concluir:** `npm run build` precisa passar; para mudanças visuais,
   conferir 1440px e 390px.

## Protocolo de Git (Git Flow)
- **Toda alteração é commitada.** Nunca deixar trabalho solto no working tree ao final de uma tarefa.
- **Branches:** `main` (produção) e `develop` (integração). Toda tarefa começa em `feature/<slug>` criada a partir de `develop`; correções urgentes em `hotfix/<slug>` a partir de `main`.
- **Commits:** Conventional Commits (`feat:`, `fix:`, `chore:`, `docs:`, `refactor:`, `test:`, `style:`), mensagem curta no imperativo em português. Um commit por tarefa, enxuto.
- **Fluxo:** feature → merge em `develop` → (quando aprovado) `release/*` → merge em `main` + tag. PRs pequenos.
- **Segurança:** nunca commitar `.env`, credenciais, `vendor/`, `node_modules/`, `dist/` ou banco de dados. Conferir `git status` antes do `git add`.

## Comandos
```bash
npm run dev      # http://localhost:5173
npm run build    # build de produção
npm run preview  # http://localhost:3000
```

## Restrições do projeto
- Paleta e tokens vivem em `src/index.css` — não introduzir cores fora da paleta.
- Fotos locais em `public/images/` com caminho relativo (`./images/...`), por causa do
  `base: "./"` do Vite. Não usar hotlink.
- Acessibilidade não é opcional: `aria-*` nos controles, foco visível e
  `prefers-reduced-motion` respeitado.
