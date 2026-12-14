import { useEffect, useRef, useState } from "react";

export default function Hero() {
  const videoRef = useRef(null);
  const [videoEnabled, setVideoEnabled] = useState(true);

  useEffect(() => {
    const video = videoRef.current;
    if (!video) return;

    // Movimento reduzido: mantém só a foto de fundo (camada .hero-media img).
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      setVideoEnabled(false);
      return;
    }

    video.play().catch(() => setVideoEnabled(false));

    // Pausa quando o hero sai da tela (economia de CPU/dados).
    const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          video.play().catch(() => {});
        } else {
          video.pause();
        }
      },
      { threshold: 0 },
    );
    observer.observe(video);
    return () => observer.disconnect();
  }, [videoEnabled]);

  return (
    <section className="hero" id="inicio">
      <div className="hero-media" aria-hidden="true">
        <img
          src="./images/hero.jpg"
          alt=""
          width="1920"
          height="1280"
          fetchPriority="high"
          decoding="async"
        />
        {videoEnabled && (
          <video
            ref={videoRef}
            className="hero-video"
            src="./videos/hero.mp4"
            poster="./images/hero-poster.jpg"
            autoPlay
            muted
            loop
            playsInline
            preload="auto"
            disablePictureInPicture
            tabIndex={-1}
          />
        )}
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
