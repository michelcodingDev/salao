import { useEffect, useRef, useState } from "react";
import { useSite } from "../lib/SiteContext";
import SmartImage from "./SmartImage";

export default function Videos() {
  const { videos, status } = useSite();
  const [activeVideo, setActiveVideo] = useState(null);
  const fecharRef = useRef(null);
  const gridRef = useRef(null);

  const abrirVideo = (video) => {
    if (video?.src) setActiveVideo(video);
  };

  // Setas do carrossel (T156): rola um cartão por clique.
  const rolarCarrossel = (direcao) => {
    const grid = gridRef.current;

    if (!grid) {
      return;
    }

    const card = grid.querySelector(".video-card");
    const espacamento = parseFloat(getComputedStyle(grid).columnGap) || 0;
    const passo = card
      ? card.getBoundingClientRect().width + espacamento
      : grid.clientWidth * 0.8;
    const reduzido =
      typeof window !== "undefined" &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    grid.scrollBy({
      left: direcao * passo,
      behavior: reduzido ? "auto" : "smooth",
    });
  };

  useEffect(() => {
    if (!activeVideo) return;

    const aoTeclar = (evento) => {
      if (evento.key === "Escape") setActiveVideo(null);
    };
    // Trava a rolagem no html E no body: só o body não impede o gesto em
    // todos os navegadores, e a página rolava atrás do modal ao abrir.
    const overflowBody = document.body.style.overflow;
    const overflowHtml = document.documentElement.style.overflow;
    document.body.style.overflow = "hidden";
    document.documentElement.style.overflow = "hidden";
    window.addEventListener("keydown", aoTeclar);
    // preventScroll: focar o botão fechar não pode rolar a página até ele.
    // try/catch: navegadores antigos lançam erro com a opção e derrubavam o modal.
    try {
      fecharRef.current?.focus({ preventScroll: true });
    } catch {
      fecharRef.current?.focus();
    }

    return () => {
      window.removeEventListener("keydown", aoTeclar);
      document.body.style.overflow = overflowBody;
      document.documentElement.style.overflow = overflowHtml;
    };
  }, [activeVideo]);

  if (status === "loading") {
    return (
      <section className="section section-videos" id="videos">
        <div className="container">
          <div className="section-head section-head-center">
            <p className="eyebrow">Vídeos</p>
            <h2>Veja como fica sua festa</h2>
            <p className="lead">Momentos especiais registrados em nossos salões.</p>
          </div>
          <div className="videos-grid">
            {[0, 1, 2].map((indice) => (
              <article key={indice} className="video-card skeleton">
                <div className="video-placeholder skeleton" />
                <div className="video-info">
                  <div className="skeleton-text" />
                  <div className="skeleton-text short" />
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>
    );
  }

  if (!videos || videos.length === 0) {
    return null;
  }

  // Mais de 3 vídeos: carrossel no desktop também (igual ao mobile/tablet);
  // até 3 mantém o grid de colunas.
  const carousel = videos.length > 3;

  return (
    <section className="section section-videos" id="videos">
      <div className="container">
        <div className="section-head section-head-center">
          <p className="eyebrow">Vídeos</p>
          <h2>Veja como fica sua festa</h2>
          <p className="lead">Momentos especiais registrados em nossos salões.</p>
        </div>

        <div className={carousel ? "videos-carousel" : undefined}>
          <div
            className={carousel ? "videos-grid videos-grid--carousel" : "videos-grid"}
            ref={gridRef}
          >
            {videos.map((video) => (
              <article
                className="video-card"
                key={video.id}
                onClick={() => abrirVideo(video)}
              >
                <button
                  type="button"
                  className="video-placeholder"
                  onClick={() => abrirVideo(video)}
                  aria-label={`Assistir: ${video.title}`}
                >
                  <SmartImage
                    src={video.cover}
                    alt=""
                    label={video.title}
                    className="video-cover"
                  />
                  <span className="video-overlay" aria-hidden="true">
                    <span className="play-icon">
                      <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M8 5v14l11-7z" />
                      </svg>
                    </span>
                  </span>
                  <span className="video-tag" aria-hidden="true">
                    {video.subtitle}
                  </span>
                </button>
                <div className="video-info">
                  <h3>{video.title}</h3>
                  <p>{video.subtitle}</p>
                </div>
              </article>
            ))}
          </div>

          {carousel ? (
            <>
              <button
                type="button"
                className="videos-seta videos-seta--prev"
                onClick={() => rolarCarrossel(-1)}
                aria-label="Mostrar vídeos anteriores"
              >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M15 19l-7-7 7-7" />
                </svg>
              </button>
              <button
                type="button"
                className="videos-seta videos-seta--next"
                onClick={() => rolarCarrossel(1)}
                aria-label="Mostrar próximos vídeos"
              >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M9 5l7 7-7 7" />
                </svg>
              </button>
            </>
          ) : null}
        </div>
      </div>

      {activeVideo ? (
        <div
          className="video-modal"
          onClick={() => setActiveVideo(null)}
        >
          <div
            className="video-modal-content"
            role="dialog"
            aria-modal="true"
            aria-label={activeVideo.title}
            onClick={(evento) => evento.stopPropagation()}
          >
            <button
              type="button"
              className="video-modal-close"
              ref={fecharRef}
              onClick={() => setActiveVideo(null)}
              aria-label="Fechar vídeo"
            >
              ×
            </button>
            {activeVideo.type === "self" ? (
              <video
                src={activeVideo.src}
                poster={activeVideo.cover || undefined}
                aria-label={activeVideo.title}
                controls
                autoPlay
                playsInline
              />
            ) : (
              <iframe
                src={`${activeVideo.src}?autoplay=1&rel=0&modestbranding=1`}
                title={activeVideo.title}
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowFullScreen
              />
            )}
          </div>
        </div>
      ) : null}
    </section>
  );
}
