import { useCallback, useRef, useState } from "react";
import { useSite } from "../lib/SiteContext";
import SmartImage from "./SmartImage";

const WHATSAPP_PATH =
  "M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z";

const ICONES = {
  prato: (
    <>
      <path d="M4 17h16" />
      <path d="M6 17a6 6 0 0 1 12 0" />
      <path d="M12 5v2" />
    </>
  ),
  salgado: (
    <>
      <path d="M4.5 13.5h15c0 3.8-3.4 6.8-7.5 6.8s-7.5-3-7.5-6.8Z" />
      <circle cx="8.5" cy="10.4" r="1.5" />
      <circle cx="12" cy="8.9" r="1.5" />
      <circle cx="15.5" cy="10.4" r="1.5" />
    </>
  ),
  hotdog: (
    <>
      <path d="M3.5 15c0-2.6 1.8-4.6 4.2-4.6h8.6c2.4 0 4.2 2 4.2 4.6s-1.8 4.6-4.2 4.6H7.7c-2.4 0-4.2-2-4.2-4.6Z" />
      <path d="M7 13.3c3-1.7 7-1.7 10 0" />
    </>
  ),
  pipoca: (
    <>
      <path d="M7 11.5h10l-1 8.5H8Z" />
      <circle cx="9.4" cy="8.4" r="2" />
      <circle cx="13" cy="7" r="2" />
      <circle cx="15.6" cy="9.4" r="1.7" />
    </>
  ),
  algodao: (
    <>
      <path d="M7 16a3 3 0 0 1 0-6 4 4 0 0 1 7.6-1.4A3.5 3.5 0 0 1 18 16H7Z" />
      <path d="M9 16v4" />
    </>
  ),
};

function Icone({ name }) {
  return (
    <svg viewBox="0 0 24 24" aria-hidden="true">
      {ICONES[name] || ICONES.prato}
    </svg>
  );
}

function CardapioSkeleton() {
  return (
    <div className="cardapio-grid skeleton">
      <div className="cardapio-principal skeleton">
        <p className="eyebrow skeleton-text short"></p>
        <div className="cardapio-palco skeleton">
          <div className="cardapio-circulo skeleton"></div>
        </div>
        <h2 className="cardapio-titulo skeleton-text"></h2>
        <p className="lead cardapio-lead skeleton-text"></p>
        <div className="cardapio-links skeleton">
          <div className="skeleton-text short"></div>
          <div className="skeleton-text short"></div>
        </div>
        <div className="cardapio-carrossel skeleton">
          <div className="cardapio-trilho skeleton">
            {[...Array(5)].map((_, i) => (
              <button key={i} type="button" className="cardapio-item skeleton" aria-hidden="true">
                <div className="cardapio-item-foto skeleton"></div>
                <span className="cardapio-item-label skeleton-text short"></span>
              </button>
            ))}
          </div>
        </div>
        <nav className="cardapio-categorias skeleton" aria-label="Atalhos do cardápio">
          {[...Array(5)].map((_, i) => (
            <button key={i} type="button" className="cardapio-categoria skeleton" aria-hidden="true">
              <div className="skeleton-text short"></div>
            </button>
          ))}
        </nav>
      </div>

      <aside className="cardapio-painel skeleton" aria-label="Detalhes do item">
        <div className="cardapio-abas skeleton">
          <button type="button" className="cardapio-aba skeleton-text short" aria-hidden="true" />
          <button type="button" className="cardapio-aba skeleton-text short" aria-hidden="true" />
        </div>
        <div className="cardapio-nota skeleton">
          <div className="cardapio-nota-badge skeleton-text short"></div>
        </div>
        <div className="cardapio-painel-corpo skeleton">
          <h3 className="cardapio-item-nome skeleton-text"></h3>
          <p className="cardapio-item-cat skeleton-text short"></p>
          <p className="cardapio-item-desc skeleton-text"></p>
          <ul className="cardapio-tags skeleton">
            {[...Array(3)].map((_, i) => (
              <li key={i} className="cardapio-tag skeleton-text short"></li>
            ))}
          </ul>
        </div>
        <div className="cardapio-acoes skeleton">
          <div className="skeleton-text short"></div>
          <div className="skeleton-text short"></div>
        </div>
      </aside>
    </div>
  );
}

export default function Cardapio() {
  const { menuItems: CARDAPIO_ITENS, packages: PACKAGES, contact, status } = useSite();
  const TOTAL = CARDAPIO_ITENS.length;
  const [ativo, setAtivo] = useState(0);
  const [aba, setAba] = useState("geral");
  const trilhoRef = useRef(null);
  const abaGeralRef = useRef(null);
  const abaPacoteRef = useRef(null);
  // O índice pode ficar fora da faixa se a API atualizar a lista após a seleção
  const item = CARDAPIO_ITENS[Math.min(ativo, TOTAL - 1)];
  const inclusos = item
    ? PACKAGES.filter((pacote) => item.packages?.includes(pacote.id))
    : [];

  if (status === "loading") {
    return <CardapioSkeleton />;
  }

  if (!item) {
    return (
      <div className="section-head">
        <p className="eyebrow">Gastronomia</p>
        <h2>Um buffet que faz a festa</h2>
        <p className="lead">Nosso cardápio estará disponível em breve.</p>
      </div>
    );
  }

  const irPara = useCallback((indice) => {
    const alvo = ((indice % TOTAL) + TOTAL) % TOTAL;
    setAtivo(alvo);

    const trilho = trilhoRef.current;
    const elemento = trilho?.children?.[alvo];
    if (!trilho || !elemento) return;

    const trilhoRect = trilho.getBoundingClientRect();
    const itemRect = elemento.getBoundingClientRect();
    const esquerda =
      trilho.scrollLeft +
      itemRect.left -
      trilhoRect.left -
      (trilhoRect.width - itemRect.width) / 2;
    trilho.scrollTo({ left: esquerda, behavior: "smooth" });
  }, []);

  const mover = (passo) => irPara(ativo + passo);

  const onCarrosselKeyDown = (event) => {
    if (event.key === "ArrowLeft") {
      event.preventDefault();
      mover(-1);
    } else if (event.key === "ArrowRight") {
      event.preventDefault();
      mover(1);
    }
  };

  const onAbasKeyDown = (event) => {
    if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
    event.preventDefault();
    const proxima = aba === "geral" ? "pacote" : "geral";
    setAba(proxima);
    (proxima === "geral" ? abaGeralRef : abaPacoteRef).current?.focus();
  };

  const numeroWhatsapp = contact?.whatsappNumber ?? "0";
  const whatsappUrl = `https://wa.me/${numeroWhatsapp}?text=${encodeURIComponent(
    `Olá! Quero saber mais sobre ${item.name} do buffet.`
  )}`;

  return (
    <div className="cardapio-grid">
      <div className="cardapio-principal">
        <p className="eyebrow">Gastronomia</p>

        <div className="cardapio-palco">
          <div className="cardapio-circulo">
            <SmartImage
              key={item.id}
              src={item.src}
              alt={item.name}
              label={item.name}
              className="cardapio-circulo-foto"
            />
          </div>
          <h2 className="cardapio-titulo">
            <span>Um buffet</span>
            <strong>que faz a festa</strong>
          </h2>
        </div>

        <p className="lead cardapio-lead">
          Frituras, hotdogs, pipoca e algodão doce — o coração dos nossos pacotes.
        </p>

        <div className="cardapio-links">
          <a className="cardapio-link" href="#planos">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M7 3v7a2 2 0 0 0 4 0V3" />
              <path d="M9 10v11" />
              <path d="M17 3c-1.4 2-2 3.8-2 5.8 0 1.6.6 2.7 2 2.7s2-1.1 2-2.7C19 6.8 18.4 5 17 3Z" />
              <path d="M17 11.5V21" />
            </svg>
            Ver pacotes
          </a>
          <a
            className="cardapio-link"
            href={whatsappUrl}
            target="_blank"
            rel="noopener noreferrer"
          >
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d={WHATSAPP_PATH} />
            </svg>
            Chamar no WhatsApp
          </a>
        </div>

        <div
          className="cardapio-carrossel"
          role="region"
          aria-roledescription="carrossel"
          aria-label="Itens do cardápio"
          tabIndex={0}
          onKeyDown={onCarrosselKeyDown}
        >
          <button
            type="button"
            className="cardapio-seta"
            aria-label="Item anterior"
            onClick={() => mover(-1)}
          >
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M15 5l-7 7 7 7" />
            </svg>
          </button>

          <div className="cardapio-trilho" ref={trilhoRef}>
            {CARDAPIO_ITENS.map((produto, index) => (
              <button
                key={produto.id}
                type="button"
                className="cardapio-item"
                style={{ "--accent": produto.accent }}
                aria-current={index === ativo ? "true" : undefined}
                aria-label={`Ver ${produto.name}`}
                onClick={() => irPara(index)}
              >
                <SmartImage
                  src={produto.src}
                  alt={produto.name}
                  label={produto.name}
                  className="cardapio-item-foto"
                />
                <span className="cardapio-item-label">{produto.short || produto.name}</span>
              </button>
            ))}
          </div>

          <button
            type="button"
            className="cardapio-seta"
            aria-label="Próximo item"
            onClick={() => mover(1)}
          >
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>

        <nav className="cardapio-categorias" aria-label="Atalhos do cardápio">
          {CARDAPIO_ITENS.map((produto, index) => (
            <button
              key={produto.id}
              type="button"
              className="cardapio-categoria"
              style={{ "--accent": produto.accent }}
              aria-current={index === ativo ? "true" : undefined}
              aria-label={`Ver ${produto.name}`}
              title={produto.name}
              onClick={() => irPara(index)}
            >
              <Icone name={produto.icon} />
              {produto.short || produto.name}
            </button>
          ))}
        </nav>

        <p className="cardapio-sr" aria-live="polite">
          {item.name} selecionado
        </p>
      </div>

      <aside className="cardapio-painel" aria-label={`Detalhes de ${item.name}`}>
        <div
          className="cardapio-abas"
          role="tablist"
          aria-label="Detalhes do item"
          onKeyDown={onAbasKeyDown}
        >
          <button
            ref={abaGeralRef}
            type="button"
            role="tab"
            id="cardapio-aba-geral"
            className="cardapio-aba"
            aria-selected={aba === "geral"}
            aria-controls="cardapio-painel"
            tabIndex={aba === "geral" ? 0 : -1}
            onClick={() => setAba("geral")}
          >
            Visão geral
          </button>
          <button
            ref={abaPacoteRef}
            type="button"
            role="tab"
            id="cardapio-aba-pacote"
            className="cardapio-aba"
            aria-selected={aba === "pacote"}
            aria-controls="cardapio-painel"
            tabIndex={aba === "pacote" ? 0 : -1}
            onClick={() => setAba("pacote")}
          >
            No pacote
          </button>
        </div>

        <div className="cardapio-nota">
          <div className="cardapio-nota-badge">
            <b>4,6</b>
            <span aria-hidden="true">★</span>
          </div>
          <small>no Google</small>
        </div>

        <div
          key={`${item.id}-${aba}`}
          id="cardapio-painel"
          className="cardapio-painel-corpo"
          role="tabpanel"
          aria-labelledby={aba === "geral" ? "cardapio-aba-geral" : "cardapio-aba-pacote"}
        >
          <h3 className="cardapio-item-nome">{item.name}</h3>
          <p className="cardapio-item-cat">{item.category}</p>

          {aba === "geral" ? (
            <>
              <p className="cardapio-item-desc">{item.description}</p>
              <ul className="cardapio-tags">
                {item.tags.map((tag) => (
                  <li key={tag} className="cardapio-tag">
                    {tag}
                  </li>
                ))}
              </ul>
            </>
          ) : (
            <>
              <p className="cardapio-item-desc">
                {inclusos.length === PACKAGES.length
                  ? "Este item faz parte do buffet de todos os pacotes:"
                  : "Este item faz parte do buffet dos pacotes:"}
              </p>
              {inclusos.length > 0 ? (
                <ul className="cardapio-pacote-lista">
                  {inclusos.map((pacote) => (
                    <li key={pacote.id}>
                      <span className="cardapio-check" aria-hidden="true">
                        ✓
                      </span>
                      {pacote.name}
                    </li>
                  ))}
                </ul>
              ) : (
                <p className="cardapio-item-desc">
                  Item servido como adicional, sob consulta.
                </p>
              )}
              <p className="cardapio-pacote-nota">
                Valores e brinquedos variam conforme o pacote escolhido.
              </p>
            </>
          )}
        </div>

        <div className="cardapio-acoes">
          <a
            className="cardapio-acao"
            href={whatsappUrl}
            target="_blank"
            rel="noopener noreferrer"
            aria-label={`Chamar no WhatsApp sobre ${item.name}`}
            title="Chamar no WhatsApp"
          >
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d={WHATSAPP_PATH} />
            </svg>
          </a>
          <a
            className="cardapio-acao"
            href="#planos"
            aria-label={`Ver pacotes que incluem ${item.name}`}
            title="Ver pacotes"
          >
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M5 12h14" />
              <path d="M13 6l6 6-6 6" />
            </svg>
          </a>
        </div>
      </aside>
    </div>
  );
}