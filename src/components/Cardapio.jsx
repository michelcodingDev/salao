import { useCallback, useEffect, useRef, useState } from "react";
import { useSite } from "../lib/SiteContext";
import SmartImage from "./SmartImage";

const WHATSAPP_PATH =
  "M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z";

const SETA_PREV = "M15 19l-7-7 7-7";
const SETA_NEXT = "M9 5l7 7-7 7";

function CardapioSkeleton() {
  return (
    <div className="cardapio-grid">
      <div className="cardapio-topo">
        <div className="section-head skeleton">
          <p className="eyebrow skeleton-text short"></p>
          <h2 className="skeleton-text"></h2>
          <p className="lead skeleton-text"></p>
        </div>
        <div className="cardapio-links">
          <div className="skeleton-text short"></div>
          <div className="skeleton-text short"></div>
        </div>
      </div>

      <div className="cardapio-trilho">
        {[...Array(4)].map((_, i) => (
          <article key={i} className="cardapio-card skeleton" aria-hidden="true">
            <div className="cardapio-card-foto skeleton"></div>
            <div className="cardapio-card-corpo">
              <h3 className="cardapio-card-nome skeleton-text"></h3>
              <p className="cardapio-card-sub skeleton-text"></p>
              <div className="cardapio-card-rodape">
                <div className="skeleton-text short"></div>
                <div className="cardapio-card-mais skeleton"></div>
              </div>
            </div>
          </article>
        ))}
      </div>
    </div>
  );
}

export default function Cardapio() {
  const { menuItems: CARDAPIO_ITENS, contact, status } = useSite();
  const trilhoRef = useRef(null);
  const [podeAnterior, setPodeAnterior] = useState(false);
  const [podeProximo, setPodeProximo] = useState(false);
  const [indiceAtivo, setIndiceAtivo] = useState(0);

  const atualizarSetas = useCallback(() => {
    const trilho = trilhoRef.current;
    if (!trilho) return;
    const maximo = trilho.scrollWidth - trilho.clientWidth;
    setPodeAnterior(trilho.scrollLeft > 4);
    setPodeProximo(trilho.scrollLeft < maximo - 4);

    // Página atual do carrossel mobile: posição do scroll / largura de um card.
    const cartao = trilho.firstElementChild;
    const espacamento = parseFloat(getComputedStyle(trilho).columnGap) || 0;
    const passo = (cartao?.getBoundingClientRect().width || trilho.clientWidth) + espacamento;
    const total = trilho.children.length;
    if (passo > 0 && total > 0) {
      const indice = Math.round(trilho.scrollLeft / passo);
      setIndiceAtivo(Math.min(Math.max(indice, 0), total - 1));
    }
  }, []);

  useEffect(() => {
    atualizarSetas();
    const trilho = trilhoRef.current;
    if (!trilho) return undefined;

    trilho.addEventListener("scroll", atualizarSetas, { passive: true });
    window.addEventListener("resize", atualizarSetas);
    return () => {
      trilho.removeEventListener("scroll", atualizarSetas);
      window.removeEventListener("resize", atualizarSetas);
    };
  }, [atualizarSetas, CARDAPIO_ITENS.length]);

  if (status === "loading") {
    return <CardapioSkeleton />;
  }

  if (!CARDAPIO_ITENS.length) {
    return (
      <div className="section-head">
        <p className="eyebrow">Gastronomia</p>
        <h2>Um buffet que faz a festa</h2>
        <p className="lead">Nosso cardápio estará disponível em breve.</p>
      </div>
    );
  }

  const rolar = (direcao) => {
    const trilho = trilhoRef.current;
    if (!trilho) return;
    const cartao = trilho.firstElementChild;
    const espacamento = parseFloat(getComputedStyle(trilho).columnGap) || 0;
    const passo =
      (cartao?.getBoundingClientRect().width || trilho.clientWidth * 0.8) + espacamento;
    const semAnimacao = window.matchMedia?.("(prefers-reduced-motion: reduce)").matches;
    trilho.scrollBy({ left: passo * direcao, behavior: semAnimacao ? "auto" : "smooth" });
  };

  const numeroWhatsapp = contact?.whatsappNumber ?? "0";
  const whatsappContato = `https://wa.me/${numeroWhatsapp}?text=${encodeURIComponent(
    contact?.whatsappMessage || "Olá! Quero saber mais sobre o buffet."
  )}`;

  return (
    <div className="cardapio-grid">
      <div className="cardapio-topo">
        <div className="section-head cardapio-head">
          <p className="eyebrow">Gastronomia</p>
          <h2>Um buffet que faz a festa</h2>
          <p className="lead">
            Frituras, hotdogs, pipoca e algodão doce — o coração dos nossos pacotes.
          </p>
        </div>

        <div className="cardapio-links">
          <a className="btn btn-gold" href="#planos">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M7 3v7a2 2 0 0 0 4 0V3" />
              <path d="M9 10v11" />
              <path d="M17 3c-1.4 2-2 3.8-2 5.8 0 1.6.6 2.7 2 2.7s2-1.1 2-2.7C19 6.8 18.4 5 17 3Z" />
              <path d="M17 11.5V21" />
            </svg>
            Ver pacotes
          </a>
          <a
            className="btn btn-outline"
            href={whatsappContato}
            target="_blank"
            rel="noopener noreferrer"
          >
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d={WHATSAPP_PATH} />
            </svg>
            Chamar no WhatsApp
          </a>
        </div>
      </div>

      <div className="cardapio-carrossel">
        <button
          type="button"
          className="cardapio-seta cardapio-seta--prev"
          onClick={() => rolar(-1)}
          disabled={!podeAnterior}
          aria-label="Item anterior"
        >
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d={SETA_PREV} />
          </svg>
        </button>

        <div
          className="cardapio-trilho"
          ref={trilhoRef}
          tabIndex={0}
          role="region"
          aria-roledescription="carrossel"
          aria-label="Itens do cardápio"
        >
          {CARDAPIO_ITENS.map((produto) => {
            const selo = produto.tags?.[0] || produto.category;
            const nota = produto.tags?.[1] || "Incluso nos pacotes";
            const whatsappItem = `https://wa.me/${numeroWhatsapp}?text=${encodeURIComponent(
              `Olá! Quero saber mais sobre ${produto.name} do buffet.`
            )}`;

            return (
              <article
                key={produto.id}
                className="cardapio-card"
                style={{ "--accent": produto.accent }}
              >
                <div className="cardapio-card-foto">
                  <SmartImage
                    src={produto.src}
                    alt={produto.name}
                    label={produto.short || produto.name}
                    className="cardapio-card-img"
                  />
                  {selo ? <span className="cardapio-card-selo">{selo}</span> : null}
                </div>

                <div className="cardapio-card-corpo">
                  <h3 className="cardapio-card-nome">{produto.name}</h3>
                  <p className="cardapio-card-sub">{produto.description}</p>

                  <div className="cardapio-card-rodape">
                    <span className="cardapio-card-nota">{nota}</span>
                    <a
                      className="cardapio-card-mais"
                      href={whatsappItem}
                      target="_blank"
                      rel="noopener noreferrer"
                      aria-label={`Chamar no WhatsApp sobre ${produto.name}`}
                      title="Chamar no WhatsApp"
                    >
                      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d={WHATSAPP_PATH} />
                      </svg>
                    </a>
                  </div>
                </div>
              </article>
            );
          })}
        </div>

        <button
          type="button"
          className="cardapio-seta cardapio-seta--next"
          onClick={() => rolar(1)}
          disabled={!podeProximo}
          aria-label="Próximo item"
        >
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d={SETA_NEXT} />
          </svg>
        </button>

        <div className="cardapio-paginacao" aria-live="polite">
          {indiceAtivo + 1} de {CARDAPIO_ITENS.length}
        </div>
      </div>
    </div>
  );
}
