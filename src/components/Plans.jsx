import { useState, useRef } from "react";
import { formatPrice } from "../data/packages";
import { useSite } from "../lib/SiteContext";
import GuestsPicker from "./GuestsPicker";

const CHECK_SVG = (
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="3.4" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
    <path d="M5 12.5l4.5 4.5L19 7.5" />
  </svg>
);

function PlansSkeleton() {
  return (
    <section className="section section-planos" id="planos">
      <div className="container">
        <div className="section-head skeleton">
          <p className="eyebrow skeleton-text short"></p>
          <h2 className="skeleton-text"></h2>
          <p className="lead skeleton-text"></p>
        </div>

        <div className="skeleton-text short" style={{ maxWidth: "300px", marginBottom: "1.5rem" }} />

        <div className="plans-grid skeleton">
          {[...Array(3)].map((_, i) => (
            <article key={i} className="plan-card skeleton">
              <div className="package-badge skeleton-text short"></div>
              <h3 className="skeleton-text"></h3>
              <p className="skeleton-text short"></p>
              <ul className="package-features skeleton">
                {[...Array(4)].map((_, j) => (
                  <li key={j} className="skeleton-text"></li>
                ))}
              </ul>
              <div className="package-price skeleton">
                <strong className="skeleton-text short"></strong>
                <span className="skeleton-text short"></span>
              </div>
              <a className="btn btn-gold skeleton" href="#" style={{ pointerEvents: "none" }}>Escolher</a>
            </article>
          ))}
        </div>
      </div>
    </section>
  );
}

export default function Plans({ guests, onGuestsChange }) {
  const { packages: PACKAGES, contact, status } = useSite();
  const [carouselIndex, setCarouselIndex] = useState(0);
  const dragRef = useRef(null);

  if (status === "loading") {
    return <PlansSkeleton />;
  }

  const whatsappFor = (pkg) =>
    `https://wa.me/${contact.whatsappNumber}?text=${encodeURIComponent(
      `${contact.whatsappMessage} Pacote: ${pkg.name} — ${guests} convidado${guests > 1 ? "s" : ""}.`
    )}`;

  const prev = () => setCarouselIndex((i) => (i > 0 ? i - 1 : i));
  const next = () => setCarouselIndex((i) => (i < PACKAGES.length - 1 ? i + 1 : i));

  const handlePointerDown = (e) => {
    dragRef.current = { startX: e.clientX, index: carouselIndex };
    e.currentTarget.setPointerCapture?.(e.pointerId);
  };

  const handlePointerMove = (e) => {
    if (!dragRef.current) return;
    const dx = e.clientX - dragRef.current.startX;
    if (!dragRef.current.locked && Math.abs(dx) > 50) {
      dragRef.current.locked = true;
      const dir = dx > 0 ? -1 : 1;
      setCarouselIndex((i) => Math.min(Math.max(i + dir, 0), PACKAGES.length - 1));
    }
  };

  const handlePointerUp = () => {
    dragRef.current = null;
  };

  const planCard = (pkg) => (
    <article
      key={pkg.id}
      className="plan-card"
      style={{ "--accent": pkg.accent, background: pkg.bg, borderTop: `6px solid ${pkg.accent}` }}
    >
      {pkg.featured ? <span className="package-badge" style={{ background: pkg.accent }}>Mais escolhido</span> : null}
      <h3 style={{ color: pkg.accent }}>{pkg.name}</h3>
      <p>{pkg.tagline}</p>
      <ul className="package-features">
        {pkg.features.map((feature) => (
          <li key={feature}>
            <span className="check" style={{ background: pkg.accent }} aria-hidden="true"></span>
            {feature}
          </li>
        ))}
      </ul>
      <div className="package-price">
        <strong style={{ color: pkg.accent }}>{formatPrice(pkg.prices[guests])}</strong>
        <span>para {guests} convidado{guests > 1 ? "s" : ""} · valor do pacote</span>
      </div>
      <a className="btn btn-gold" href={whatsappFor(pkg)} target="_blank" rel="noopener noreferrer" style={{ background: pkg.accent, boxShadow: `0 6px 0 ${pkg.accent}99` }}>Escolher {pkg.name}</a>
    </article>
  );

  return (
    <section className="section section-planos" id="planos">
      <div className="container">
        <div className="section-head">
          <p className="eyebrow">Cardápios</p>
          <h2>Nossos Pacotes</h2>
          <p className="lead">Três formatos para festas de 30 a 60 convidados.</p>
        </div>

        <GuestsPicker guests={guests} onChange={onGuestsChange} />

        {/* Desktop: grade de 3 colunas */}
        <div className="plans-grid">
          {PACKAGES.map((pkg) => planCard(pkg))}
        </div>

        {/* Mobile: carrossel com 1 card por slide (tela cheia) */}
        <div className="plans-carousel" aria-label="Pacotes em carrossel">
          <div className="plans-palco">
            <div
              className="plans-viewport"
              onPointerDown={handlePointerDown}
              onPointerMove={handlePointerMove}
              onPointerUp={handlePointerUp}
            >
              <div
                className="plans-track"
                style={{ transform: `translateX(${-carouselIndex * 100}%)` }}
              >
                {PACKAGES.map((pkg) => (
                  <div className="plans-slide" key={pkg.id}>
                    {planCard(pkg)}
                  </div>
                ))}
              </div>
            </div>
            <button
              type="button"
              className="plans-seta plans-seta--prev"
              onClick={prev}
              disabled={carouselIndex === 0}
              aria-label="Pacote anterior"
            >
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M15 19l-7-7 7-7" />
              </svg>
            </button>
            <button
              type="button"
              className="plans-seta plans-seta--next"
              onClick={next}
              disabled={carouselIndex === PACKAGES.length - 1}
              aria-label="Próximo pacote"
            >
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9 5l7 7-7 7" />
              </svg>
            </button>
          </div>
          <div className="plans-nav">
            <div className="carousel-pagination" aria-live="polite">
              {carouselIndex + 1} de {PACKAGES.length}
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
