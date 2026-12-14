import { useSite } from "../lib/SiteContext";

function FaqSkeleton() {
  return (
    <section className="section section-faq" id="faq">
      <div className="container">
        <div className="section-head skeleton">
          <p className="eyebrow skeleton-text short"></p>
          <h2 className="faq-title skeleton-text"></h2>
          <p className="faq-sub skeleton-text"></p>
        </div>

        <div className="faq-list skeleton">
          {[...Array(5)].map((_, i) => (
            <details key={i} className="skeleton" aria-hidden="true">
              <summary className="skeleton-text"></summary>
              <p className="skeleton-text short"></p>
            </details>
          ))}
        </div>
      </div>
    </section>
  );
}

export default function Faq() {
  const { faqs: FAQ, status } = useSite();

  if (status === "loading") {
    return <FaqSkeleton />;
  }

  return (
    <section className="section section-faq" id="faq">
      <div className="container">
        <div className="section-head">
          <p className="eyebrow">FAQ</p>
          <h2 className="faq-title">Perguntas frequentes.</h2>
          <p className="faq-sub">Dúvidas antes de reservar a festa.</p>
        </div>

        <div className="faq-list">
          {FAQ.map((item, index) => (
            <details key={item.question} open={index === 0}>
              <summary>{item.question}</summary>
              <p>{item.answer}</p>
            </details>
          ))}
        </div>
      </div>
    </section>
  );
}