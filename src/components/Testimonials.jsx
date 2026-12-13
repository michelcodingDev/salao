import { useCallback, useRef, useState } from "react";
import { useSite } from "../lib/SiteContext";

/** 0 = frente, 1 = lateral visível, 2 = escondido */
function distanceOf(index, active, total) {
  const diff = (index - active + total) % total;
  if (diff === 0) return 0;
  if (diff === 1 || diff === total - 1) return 1;
  return 2;
}

function TestimonialsSkeleton() {
  return (
    <section className="section section-depoimentos" id="depoimentos">
      <div className="container">
        <div className="section-head section-head-center skeleton">
          <p className="eyebrow skeleton-text short"></p>
          <h2 className="skeleton-text"></h2>
          <div className="estrelas skeleton">
            <div className="skeleton-text short"></div>
          </div>
        </div>

        <div
          className="roda skeleton"
          style={{ "--n": 3 }}
          aria-hidden="true"
        >
          <div className="roda-palco skeleton">
            {[...Array(3)].map((_, index) => (
              <figure key={index} className="depoimento skeleton" style={{ "--i": index }} aria-hidden="true">
                <blockquote className="skeleton-text"></blockquote>
                <figcaption className="depoimento-autor skeleton">
                  <span className="avatar skeleton" aria-hidden="true" />
                  <span>
                    <b className="skeleton-text short"></b>
                    <small className="skeleton-text short"></small>
                  </span>
                </figcaption>
              </figure>
            ))}
          </div>

          <div className="roda-controles skeleton">
            <div className="skeleton-text short"></div>
            <span className="roda-contagem skeleton-text short"></span>
            <div className="skeleton-text short"></div>
          </div>
        </div>
      </div>
    </section>
  );
}

export default function Testimonials() {
  const { testimonials: TESTIMONIALS, status } = useSite();
  const TOTAL = TESTIMONIALS.length;
  const [giro, setGiro] = useState(0);
  const active = TOTAL > 0 ? ((giro % TOTAL) + TOTAL) % TOTAL : 0;
  const drag = useRef(null);

  if (status === "loading") {
    return <TestimonialsSkeleton />;
  }

  const go = useCallback((step) => {
    setGiro((current) => current + step);
  }, []);

  const handleKeyDown = (event) => {
    if (event.key === "ArrowLeft") {
      event.preventDefault();
      go(-1);
    } else if (event.key === "ArrowRight") {
      event.preventDefault();
      go(1);
    }
  };

  const handlePointerDown = (event) => {
    if (event.pointerType === "mouse" && event.button !== 0) return;
    drag.current = { x: event.clientX, y: event.clientY };
  };

  const handlePointerUp = (event) => {
    const start = drag.current;
    drag.current = null;
    if (!start) return;
    const dx = event.clientX - start.x;
    const dy = event.clientY - start.y;
    if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
      go(dx < 0 ? 1 : -1);
    }
  };

  return (
    <section className="section section-depoimentos" id="depoimentos">
      <div className="container">
        <div className="section-head section-head-center">
          <p className="eyebrow">Depoimentos</p>
          <h2>Quem fez festa aqui, recomenda</h2>
          <div className="estrelas" aria-label="Nota 4,6 de 5 no Google">
            <b>4,6</b>
            <span aria-hidden="true">★★★★★</span>
            <small>no Google</small>
          </div>
        </div>

        <div
          className="roda"
          style={{ "--n": TOTAL, "--giro": giro }}
          role="region"
          aria-roledescription="carrossel"
          aria-label="Depoimentos de clientes"
          tabIndex={0}
          onKeyDown={handleKeyDown}
          onPointerDown={handlePointerDown}
          onPointerUp={handlePointerUp}
          onPointerCancel={() => {
            drag.current = null;
          }}
        >
          <div className="roda-palco">
            {TESTIMONIALS.map((item, index) => {
              const distancia = distanceOf(index, active, TOTAL);
              const diff = (index - active + TOTAL) % TOTAL;
              const step = diff === 1 ? 1 : diff === TOTAL - 1 ? -1 : 0;
              const lateral = distancia === 1;

              return (
                <figure
                  key={item.name}
                  className="depoimento"
                  style={{ "--i": index }}
                  data-distancia={distancia}
                  aria-hidden={distancia === 2}
                  role={lateral ? "button" : undefined}
                  tabIndex={lateral ? 0 : -1}
                  aria-label={lateral ? `Ver depoimento de ${item.name}` : undefined}
                  onClick={lateral ? () => go(step) : undefined}
                  onKeyDown={
                    lateral
                      ? (event) => {
                          if (event.key === "Enter" || event.key === " ") {
                            event.preventDefault();
                            go(step);
                          }
                        }
                      : undefined
                  }
                >
                  <blockquote>{item.text}</blockquote>
                  <figcaption className="depoimento-autor">
                    <span className="avatar" aria-hidden="true">
                      {item.name.charAt(0)}
                    </span>
                    <span>
                      <b>{item.name}</b>
                      <small>{item.role}</small>
                    </span>
                  </figcaption>
                </figure>
              );
            })}
          </div>

          <div className="roda-controles">
            <button type="button" aria-label="Depoimento anterior" onClick={() => go(-1)}>
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M15 5l-7 7 7 7" />
              </svg>
            </button>
            <span className="roda-contagem" aria-live="polite">
              <b>{active + 1}</b> de {TOTAL}
            </span>
            <button type="button" aria-label="Próximo depoimento" onClick={() => go(1)}>
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9 5l7 7-7 7" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </section>
  );
}