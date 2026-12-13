export default function Hero() {
  return (
    <section className="hero" id="inicio">
      <div className="hero-media" aria-hidden="true">
        <img
          src="./images/hero.jpg"
          alt=""
          width="1600"
          height="1067"
          fetchPriority="high"
          decoding="async"
        />
      </div>

      <div className="container hero-grid">
        <div className="hero-copy">
          <p className="eyebrow">Salão de Festas</p>
          <h1>
            A festa perfeita tem <span className="accent">pacote</span>.
          </h1>
          <p className="lead">
            Salão com jogos de mesas, buffet de frituras, hotdogs feitos na hora, serviço de
            garçom, piscina, cama elástica e pipoca com algodão doce. Tudo pronto para a sua
            festa de até 60 convidados.
          </p>
          <div className="hero-actions">
            <a className="btn btn-gold" href="#planos">
              Escolher meu pacote
            </a>
            <a className="btn btn-outline" href="#detalhes">
              Ver detalhes
            </a>
          </div>
        </div>
      </div>
    </section>
  );
}
