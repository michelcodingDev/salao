import { useCallback, useEffect, useRef, useState } from "react";
import { useSite } from "../lib/SiteContext";
import SmartImage from "./SmartImage";

const numero = (indice) => String(indice + 1).padStart(2, "0");

function EspacoSkeleton() {
  return (
    <section className="section section-espaco" id="espaco">
      <div className="container">
        <div className="section-head">
          <p className="eyebrow">Espaço</p>
          <h2>Este é o seu palco.</h2>
          <p className="lead">Do salão de mesas ao futebol de sabão: deslize para conhecer cada canto da festa.</p>
        </div>
        <div className="palco-slider skeleton">
          <div className="palco-foto skeleton"></div>
          <div className="palco-pontos">
            {[...Array(3)].map((_, i) => (
              <button key={i} type="button" className="palco-ponto skeleton" aria-hidden="true">
                <span aria-hidden="true" />
              </button>
            ))}
          </div>
          <div className="palco-painel skeleton">
            <div className="palco-topo">
              <p className="palco-contador skeleton-text short"></p>
              <span className="palco-selo skeleton-text short"></span>
            </div>
            <div className="palco-texto">
              <div className="skeleton-text"></div>
              <div className="skeleton-text short"></div>
            </div>
            <div className="palco-rodape">
              <div className="skeleton-text short"></div>
              <div className="palco-nav skeleton">
                <div className="skeleton-text short"></div>
                <div className="skeleton-text short"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}

export default function Espaco() {
  const { attractions: ESPACO_ATRACOES, status } = useSite();
  const [ativo, setAtivo] = useState(0);
  const toqueX = useRef(null);
  const abasRef = useRef([]);
  const TOTAL = ESPACO_ATRACOES.length;
  const item = ESPACO_ATRACOES[ativo];

  // Mobile (T173): mantém a aba ativa visível na faixa (rola horizontal só
  // dentro do carrossel de abas, sem mexer no scroll vertical da página).
  useEffect(() => {
    const aba = abasRef.current[ativo];
    const faixa = aba?.parentElement;
    if (!aba || !faixa) return;
    const faixaRect = faixa.getBoundingClientRect();
    const abaRect = aba.getBoundingClientRect();
    const destino =
      faixa.scrollLeft +
      (abaRect.left - faixaRect.left) -
      (faixa.clientWidth - abaRect.width) / 2;
    const reduzir = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    faixa.scrollTo({ left: Math.max(0, destino), behavior: reduzir ? "auto" : "smooth" });
  }, [ativo]);

  if (status === "loading") {
    return <EspacoSkeleton />;
  }

  const irPara = useCallback((indice) => {
    setAtivo(((indice % TOTAL) + TOTAL) % TOTAL);
  }, []);

  const mover = (passo) => irPara(ativo + passo);

  const onKeyDown = (event) => {
    if (event.key === "ArrowLeft") {
      event.preventDefault();
      mover(-1);
    } else if (event.key === "ArrowRight") {
      event.preventDefault();
      mover(1);
    }
  };

  const onTouchStart = (event) => {
    toqueX.current = event.touches[0]?.clientX ?? null;
  };

  const onTouchEnd = (event) => {
    if (toqueX.current == null) return;
    const delta = (event.changedTouches[0]?.clientX ?? toqueX.current) - toqueX.current;
    if (Math.abs(delta) > 45) mover(delta < 0 ? 1 : -1);
    toqueX.current = null;
  };

  if (!item) {
    return null;
  }

  return (
    <section className="section section-espaco" id="espaco">
      <div className="container">
        <div className="section-head">
          <p className="eyebrow">Espaço</p>
          <h2>Este é o seu palco.</h2>
          <p className="lead">
            Do salão de mesas ao futebol de sabão: deslize para conhecer cada canto da festa.
          </p>
        </div>

        <div
          className="palco-slider"
          role="group"
          aria-roledescription="carrossel"
          aria-label="Atrações do espaço"
          onKeyDown={onKeyDown}
          onTouchStart={onTouchStart}
          onTouchEnd={onTouchEnd}
        >
          <div className="palco-foto">
            {ESPACO_ATRACOES.map((atracao, indice) => (
              <div
                key={atracao.id}
                className={`palco-foto-slide${indice === ativo ? " is-ativa" : ""}`}
                aria-hidden={indice !== ativo}
              >
                <SmartImage
                  src={atracao.src}
                  alt={atracao.title}
                  label={atracao.title}
                  className="palco-foto-img"
                />
              </div>
            ))}
            {item.credit ? (
              <a
                className="palco-credito"
                href={item.creditUrl}
                target="_blank"
                rel="noopener noreferrer"
              >
                {item.credit}
              </a>
            ) : null}
          </div>

          <div className="palco-pontos" role="group" aria-label="Escolher atração">
            {ESPACO_ATRACOES.map((atracao, indice) => (
              <button
                key={atracao.id}
                type="button"
                className={`palco-ponto${indice === ativo ? " is-ativo" : ""}`}
                style={{ "--ponto": atracao.accent }}
                onClick={() => irPara(indice)}
                aria-label={atracao.title}
                aria-current={indice === ativo ? "true" : undefined}
              >
                <span aria-hidden="true" />
              </button>
            ))}
          </div>

          <div className="palco-painel" style={{ "--selo": item.accent }}>
            <div className="palco-topo">
              <p className="palco-contador">
                <strong>{numero(ativo)}</strong>
                <span>/ {String(TOTAL).padStart(2, "0")}</span>
              </p>
              <span className="palco-selo">{item.selo}</span>
            </div>

            <div className="palco-texto" aria-live="polite">
              <div className="palco-texto-inner" key={item.id}>
                <h3>{item.title}</h3>
                <p>{item.description}</p>
              </div>
            </div>

            <div className="palco-rodape">
              <a className="btn btn-gold" href="#planos">
                Ver pacotes
              </a>
              <div className="palco-nav">
                <button
                  type="button"
                  className="palco-seta"
                  onClick={() => mover(-1)}
                  aria-label="Atração anterior"
                >
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 15l6-6 6 6" />
                  </svg>
                </button>
                <button
                  type="button"
                  className="palco-seta"
                  onClick={() => mover(1)}
                  aria-label="Próxima atração"
                >
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 9l6 6 6-6" />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        {/* Mobile (T173): abas com miniatura para escolher a atração, como
            a barra de categorias do layout de referência. No desktop fica
            oculta — lá quem navega são os pontos e as setas. */}
        <div className="palco-abas" role="group" aria-label="Atrações do espaço">
          {ESPACO_ATRACOES.map((atracao, indice) => (
            <button
              key={atracao.id}
              ref={(el) => {
                abasRef.current[indice] = el;
              }}
              type="button"
              className={`palco-aba${indice === ativo ? " is-ativa" : ""}`}
              style={{ "--ponto": atracao.accent }}
              onClick={() => irPara(indice)}
              aria-label={`Ver ${atracao.title}`}
              aria-current={indice === ativo ? "true" : undefined}
            >
              <span className="palco-aba-thumb" aria-hidden="true">
                <SmartImage src={atracao.src} alt="" label={atracao.title} className="palco-aba-img" />
              </span>
              <span className="palco-aba-nome">{atracao.title}</span>
            </button>
          ))}
        </div>
      </div>
    </section>
  );
}