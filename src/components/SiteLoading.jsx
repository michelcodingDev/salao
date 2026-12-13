const LINKS = [0, 1, 2, 3];
const CARDS = [0, 1, 2];

export default function SiteLoading() {
  return (
    <main
      id="conteudo"
      className="site-loading"
      role="status"
      aria-live="polite"
      aria-busy="true"
    >
      <div className="container" aria-hidden="true">
        <div className="loading-nav">
          <span className="skeleton loading-logo" />
          <div className="loading-nav-links">
            {LINKS.map((indice) => (
              <span className="skeleton" key={indice} />
            ))}
          </div>
          <span className="skeleton loading-nav-cta" />
        </div>

        <div className="loading-hero">
          <span className="skeleton loading-eyebrow" />
          <span className="skeleton loading-h1" />
          <span className="skeleton loading-h1 loading-h1-curta" />
          <span className="skeleton loading-lead" />
          <span className="skeleton loading-lead loading-lead-curta" />
          <div className="loading-actions">
            <span className="skeleton" />
            <span className="skeleton" />
          </div>
        </div>

        <div className="loading-secao">
          <span className="skeleton loading-secao-titulo" />
          <div className="loading-cards">
            {CARDS.map((indice) => (
              <div className="loading-card" key={indice}>
                <span className="skeleton loading-card-img" />
                <span className="skeleton loading-card-linha" />
                <span className="skeleton loading-card-linha curta" />
              </div>
            ))}
          </div>
        </div>
      </div>

      <p className="loading-status">
        <span className="loading-status-bola" aria-hidden="true" />
        Preparando a festa…
      </p>
    </main>
  );
}
