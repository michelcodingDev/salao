import { useCallback, useEffect, useRef, useState } from "react";
import { useSite } from "../lib/SiteContext";

export default function Hero() {
  const { contact, status } = useSite();
  const heroTitle = contact.hero_title || "A festa perfeita";
  // Configurações do vídeo do hero vindo das Configurações do Site (key/value)
  const heroVideoType = contact.hero_video_type; // 'youtube' | 'vimeo' | 'self'
  const heroVideoSrc = contact.hero_video_src; // URL do YouTube/Vimeo ou caminho do arquivo
  const heroVideoCover = contact.hero_video_cover; // URL da capa/miniatura
  const heroLead = contact.hero_lead || "Salão com jogos de mesas, buffet de frituras, hotdogs feitos na hora, serviço de garçom, piscina, cama elástica e pipoca com algodão doce. Tudo pronto para a sua festa de até 60 convidados.";
  const videoRef = useRef(null);
  const [soundOn, setSoundOn] = useState(false);
  // Movimento reduzido: nem monta o vídeo — fica só a foto de fundo.
  const [videoEnabled] = useState(
    () =>
      typeof window === "undefined" ||
      !window.matchMedia("(prefers-reduced-motion: reduce)").matches,
  );

  // Ref estável: força `muted` só no mount (um callback inline rodaria a
  // cada render e religaria o mute ao ativar o som).
  const setVideoRef = useCallback((el) => {
    if (el) el.muted = true;
    videoRef.current = el;
  }, []);

  const toggleSound = () => {
    const video = videoRef.current;
    if (!video) return;
    const next = !soundOn;
    video.muted = !next;
    video.volume = 0.9;
    if (next) video.play().catch(() => {});
    setSoundOn(next);
  };

  useEffect(() => {
    const video = videoRef.current;
    if (!video) return;

    // Toca já (o atributo autoPlay nem sempre dispara sozinho) e pausa
    // quando o hero sai da tela. NUNCA desmontar o vídeo por erro de play():
    // na T114 um AbortError derrubava o elemento e sobrava só a imagem.
    const tryPlay = () => {
      if (video.paused) video.play().catch(() => {});
    };
    tryPlay();
    video.addEventListener("canplay", tryPlay);

    const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          tryPlay();
        } else {
          video.pause();
        }
      },
      { threshold: 0 },
    );
    observer.observe(video);
    return () => {
      observer.disconnect();
      video.removeEventListener("canplay", tryPlay);
    };
  }, []);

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
            // `muted` via JSX nem sempre aplica a propriedade no Chrome —
            // sem ela o autoplay é bloqueado. Forçamos no ref callback.
            ref={setVideoRef}
            className="hero-video"
            src={heroVideoSrc || "./videos/hero.mp4"}
            poster={heroVideoCover || "./images/hero-poster.jpg"}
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
            {heroTitle}.
          </h1>
          <p className="lead">
            {heroLead}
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

      {videoEnabled && (
        <button
          type="button"
          className="hero-sound"
          onClick={toggleSound}
          aria-pressed={soundOn}
          aria-label={soundOn ? "Desativar som do vídeo" : "Ativar som do vídeo"}
        >
          {soundOn ? (
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              strokeWidth="2"
              strokeLinecap="round"
              strokeLinejoin="round"
              aria-hidden="true"
            >
              <path d="M11 5 6 9H3v6h3l5 4z" fill="currentColor" stroke="none" />
              <path d="M15.5 8.5a5 5 0 0 1 0 7" />
              <path d="M18.5 5.5a9 9 0 0 1 0 13" />
            </svg>
          ) : (
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              strokeWidth="2"
              strokeLinecap="round"
              strokeLinejoin="round"
              aria-hidden="true"
            >
              <path d="M11 5 6 9H3v6h3l5 4z" fill="currentColor" stroke="none" />
              <path d="m16 9 5 6M21 9l-5 6" />
            </svg>
          )}
          {soundOn ? "Som ligado" : "Ativar som"}
        </button>
      )}
    </section>
  );
}
