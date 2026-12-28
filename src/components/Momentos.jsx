import { useEffect, useRef, useState } from "react";
import { useSite } from "../lib/SiteContext";
import SmartImage from "./SmartImage";

function MomentosSkeleton() {
  return (
    <section className="section section-momentos" id="momentos">
      <div className="mural skeleton">
        <div className="mural-palco skeleton">
          <div className="mural-centro">
            <div className="mural-cabeca skeleton">
              <p className="eyebrow skeleton-text short"></p>
              <h2 className="skeleton-text"></h2>
            </div>
          </div>
          <div className="mural-cena skeleton">
            {[...Array(2)].map((_, slideIndex) => (
              <div key={slideIndex} className="mural-slide">
                {[...Array(2)].map((_, i) => (
                  <div key={i} className="lembranca skeleton" style={{ "--i": slideIndex * 2 + i }} aria-hidden="true">
                    <div className="lembranca-balanco skeleton">
                      <span className="balao skeleton" aria-hidden="true" />
                      <div className="quadro skeleton">
                        <div className="quadro-img skeleton"></div>
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}

export default function Momentos() {
  const { gallery: MOMENTOS_PHOTOS, status } = useSite();
  const [selected, setSelected] = useState(null);
  const palcoRef = useRef(null);

  const TOTAL = MOMENTOS_PHOTOS.length;
  // 2 fotos por página no carrossel mobile/tablet (no desktop os slides
  // usam display: contents e o mural 3D mostra todas as fotos).
  const SLIDES = [];
  for (let i = 0; i < TOTAL; i += 2) {
    SLIDES.push(MOMENTOS_PHOTOS.slice(i, i + 2));
  }

  if (status === "loading") {
    return <MomentosSkeleton />;
  }

  // Parallax: progresso de scroll (--p) e posição do mouse (--mx / --my)
  useEffect(() => {
    const palco = palcoRef.current;
    if (!palco) return;

    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reduceMotion) return;

    let frame = 0;

    const updateProgress = () => {
      frame = 0;
      const rect = palco.getBoundingClientRect();
      const vh = window.innerHeight || 1;
      const progress = Math.min(1, Math.max(0, (vh - rect.top) / (vh + rect.height)));
      palco.style.setProperty("--p", progress.toFixed(3));
    };

    const onScroll = () => {
      if (frame) return;
      frame = window.requestAnimationFrame(updateProgress);
    };

    const onPointerMove = (event) => {
      const rect = palco.getBoundingClientRect();
      if (!rect.width || !rect.height) return;
      const mx = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
      const my = ((event.clientY - rect.top) / rect.height - 0.5) * 2;
      palco.style.setProperty("--mx", mx.toFixed(3));
      palco.style.setProperty("--my", my.toFixed(3));
    };

    const resetPointer = () => {
      palco.style.setProperty("--mx", "0");
      palco.style.setProperty("--my", "0");
    };

    updateProgress();
    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll);
    palco.addEventListener("pointermove", onPointerMove);
    palco.addEventListener("pointerleave", resetPointer);

    return () => {
      window.removeEventListener("scroll", onScroll);
      window.removeEventListener("resize", onScroll);
      palco.removeEventListener("pointermove", onPointerMove);
      palco.removeEventListener("pointerleave", resetPointer);
      if (frame) window.cancelAnimationFrame(frame);
    };
  }, []);

  useEffect(() => {
    if (!selected) return;
    const onKey = (event) => {
      if (event.key === "Escape") setSelected(null);
    };
    window.addEventListener("keydown", onKey);
    return () => window.removeEventListener("keydown", onKey);
  }, [selected]);

  const selectedIndex = selected
    ? MOMENTOS_PHOTOS.findIndex((photo) => photo.src === selected.src)
    : -1;

  const goTo = (step) => {
    if (selectedIndex < 0) return;
    const nextIndex =
      (selectedIndex + step + MOMENTOS_PHOTOS.length) % MOMENTOS_PHOTOS.length;
    setSelected(MOMENTOS_PHOTOS[nextIndex]);
  };

  return (
    <>
      <section className="section section-momentos" id="momentos">
        <div className="mural">
          <div className="mural-palco" ref={palcoRef}>
            <div className="mural-centro">
              <div className="mural-cabeca">
                <p className="eyebrow">Galeria</p>
                <h2>Momentos que viram lembrança</h2>
              </div>
            </div>

            <div className="mural-cena">
              {SLIDES.map((slide, slideIndex) => (
                <div key={slideIndex} className="mural-slide">
                  {slide.map((photo, index) => (
                <div
                  key={photo.src}
                  className="lembranca"
                  style={{
                    "--x": photo.x,
                    "--y": photo.y,
                    "--z": photo.z,
                    "--r": photo.r,
                    "--l": photo.l,
                    "--xm": photo.xm,
                    "--ym": photo.ym,
                    "--cor": photo.cor,
                    "--i": index,
                  }}
                >
                  <div className="lembranca-balanco">
                    <span className="balao" aria-hidden="true" />
                    <button
                      type="button"
                      className="quadro"
                      onClick={() => setSelected(photo)}
                      aria-label={`Ampliar foto: ${photo.label}`}
                    >
                      <SmartImage
                        src={photo.src}
                        alt={photo.label}
                        label={photo.label}
                        className="quadro-img"
                      />
                      <span className="quadro-lupa" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                          <circle cx="10.5" cy="10.5" r="6" />
                          <path d="M15 15l5 5M10.5 8v5M8 10.5h5" />
                        </svg>
                      </span>
                    </button>
                  </div>
                </div>
                  ))}
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      {selected ? (
        <div
          className="lightbox"
          role="dialog"
          aria-modal="true"
          aria-label={selected.label}
          onClick={() => setSelected(null)}
        >
          <button type="button" className="lightbox-close" aria-label="Fechar" onClick={() => setSelected(null)}>
            ×
          </button>
          <button
            type="button"
            className="lightbox-arrow lightbox-arrow-prev"
            aria-label="Foto anterior"
            onClick={() => goTo(-1)}
          >
            ‹
          </button>
          <div className="lightbox-content" onClick={(event) => event.stopPropagation()}>
            <SmartImage src={selected.src} alt={selected.label} label={selected.label} className="lightbox-bg" />
            <span className="lightbox-label">{selected.label}</span>
          </div>
          <button
            type="button"
            className="lightbox-arrow lightbox-arrow-next"
            aria-label="Próxima foto"
            onClick={() => goTo(1)}
          >
            ›
          </button>
        </div>
      ) : null}
    </>
  );
}