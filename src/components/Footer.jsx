import { useSite } from "../lib/SiteContext";

const NAVEGAÇÃO = [
  ["Início", "#inicio"],
  ["Espaço", "#espaco"],
  ["Gastronomia", "#gastronomia"],
  ["Planos", "#planos"],
  ["Depoimentos", "#depoimentos"],
  ["FAQ", "#faq"],
];

export default function Footer() {
  const { contact } = useSite();
  const numero = contact?.whatsappNumber ?? "0";
  const mensagem = encodeURIComponent(
    contact?.whatsappMessage || "Olá! Quero saber mais sobre o salão."
  );

  return (
    <footer className="site-footer">
      <div className="footer-confete" aria-hidden="true" />
      <div className="container footer-inner">
        <div className="footer-top">
          <div className="footer-marca">
            <img
              className="footer-logo"
              src="./images/logo-vila-renata.webp"
              alt="Espaço Vila Renata"
              width="1200"
              height="634"
            />
            <p className="footer-descricao">
              Pacotes completos para salões de festas.
            </p>
            <a
              className="footer-contato"
              href={`https://wa.me/${numero}?text=${mensagem}`}
              target="_blank"
              rel="noopener noreferrer"
            >
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.58 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .58 3.6 1 1 0 0 1-.25 1Z" />
              </svg>
              Falar no WhatsApp
            </a>
          </div>

          <nav className="footer-coluna" aria-label="Navegação do rodapé">
            <p className="footer-coluna-titulo">Navegue</p>
            <ul className="footer-list">
              {NAVEGAÇÃO.map(([rotulo, href]) => (
                <li key={href}>
                  <a href={href}>{rotulo}</a>
                </li>
              ))}
            </ul>
          </nav>

          <div className="footer-coluna">
            <p className="footer-coluna-titulo">A festa</p>
            <ul className="footer-list footer-list-fatos">
              <li>30 a 60 convidados</li>
              <li>Até 4 horas de festa</li>
              <li>3 pacotes para escolher</li>
            </ul>
          </div>
        </div>

        <div className="footer-fine">
          <span>© 2026 Salão de Festas.</span>
          <span className="footer-fine-credit">
            <span className="footer-fine-credit-text">Desenvolvido por</span>
            <a
              className="footer-fine-link"
              href="https://wa.me/5551981003900?text=Ol%C3%A1!%20Vim%20pelo%20site%20do%20Espa%C3%A7o%20Vila%20Renata%20e%20gostaria%20de%20conversar%20com%20a%20Penseclick."
              target="_blank"
              rel="noopener noreferrer"
              aria-label="Falar com a Penseclick no WhatsApp"
            >
              <img
                className="footer-fine-logo"
                src="./images/penseclick-fundo-claro.png"
                alt=""
              />
            </a>
          </span>
        </div>
      </div>
    </footer>
  );
}
