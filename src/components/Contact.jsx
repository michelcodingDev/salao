import { useState } from "react";
import { CONTACT } from "../data/site";
import { GUEST_TIERS } from "../data/packages";

const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

const PKS = {
  basico: "Básico",
  intermediario: "Intermediário",
  premium: "Premium",
};

export default function Contact() {
  const [nome, setNome] = useState("");
  const [email, setEmail] = useState("");
  const [whatsapp, setWhatsapp] = useState("");
  const [data, setData] = useState("");
  const [guests, setGuests] = useState(30);
  const [pkg, setPkg] = useState("basico");
  const [msg, setMsg] = useState("");
  const [erro, setErro] = useState("");

  const enviar = (event) => {
    event.preventDefault();

    if (!nome.trim()) {
      setErro("Informe o nome do aniversariante.");
      return;
    }
    if (!EMAIL_RE.test(email.trim())) {
      setErro("Informe um e-mail válido para receber a confirmação.");
      return;
    }
    const digits = whatsapp.replace(/\D/g, "");
    if (digits && digits.length < 10) {
      setErro("Informe um WhatsApp válido com DDD.");
      return;
    }

    const texto = [
      CONTACT.whatsappMessage,
      `Nome: ${nome.trim()}`,
      `E-mail: ${email.trim()}`,
      `WhatsApp: ${digits || "-"}`,
      `Data: ${data || "-"}`,
      `Convidados: ${guests}`,
      `Pacote: ${PKS[pkg] || pkg}`,
      `Mensagem: ${msg.trim() || "-"}`,
    ].join("\n");

    window.open(`https://wa.me/${CONTACT.whatsappNumber}?text=${encodeURIComponent(texto)}`, "_blank", "noopener");
  };

  return (
    <section className="section" id="contato">
      <div className="container">
        <div className="section-head">
          <p className="eyebrow">Contato</p>
          <h2>Vamos marcar a festa?</h2>
          <p className="lead">Preencha os dados que a gente vai usar para te passar as datas e o orçamento.</p>
        </div>

        <form className="contact" onSubmit={enviar} noValidate>
          <div className="contact-grid">
            <div className="contact-field">
              <label className="contact-label" htmlFor="contato-nome">Nome</label>
              <input
                id="contato-nome"
                className="contact-input"
                type="text"
                value={nome}
                onChange={(event) => setNome(event.target.value)}
                autoComplete="name"
                required
              />
            </div>
            <div className="contact-field">
              <label className="contact-label" htmlFor="contato-email">E-mail</label>
              <input
                id="contato-email"
                className="contact-input"
                type="email"
                value={email}
                onChange={(event) => setEmail(event.target.value)}
                autoComplete="email"
                required
              />
            </div>
            <div className="contact-field">
              <label className="contact-label" htmlFor="contato-whatsapp">WhatsApp</label>
              <input
                id="contato-whatsapp"
                className="contact-input"
                type="tel"
                value={whatsapp}
                onChange={(event) => setWhatsapp(event.target.value)}
                autoComplete="tel"
                placeholder="(11) 99999-9999"
              />
            </div>
            <div className="contact-field">
              <label className="contact-label" htmlFor="contato-data">Data da festa</label>
              <input
                id="contato-data"
                className="contact-input"
                type="date"
                value={data}
                onChange={(event) => setData(event.target.value)}
              />
            </div>
            <div className="contact-field">
              <label className="contact-label" htmlFor="contato-convidados">Convidados</label>
              <select
                id="contato-convidados"
                className="contact-input contact-select"
                value={guests}
                onChange={(event) => setGuests(Number(event.target.value))}
              >
                {GUEST_TIERS.map((tier) => (
                  <option key={tier} value={tier}>{tier}</option>
                ))}
              </select>
            </div>
            <div className="contact-field">
              <label className="contact-label" htmlFor="contato-pacote">Pacote</label>
              <select
                id="contato-pacote"
                className="contact-input contact-select"
                value={pkg}
                onChange={(event) => setPkg(event.target.value)}
              >
                <option value="basico">Básico</option>
                <option value="intermediario">Intermediário</option>
                <option value="premium">Premium</option>
              </select>
            </div>
            <div className="contact-field contact-field-full">
              <label className="contact-label" htmlFor="contato-msg">Mensagem</label>
              <textarea
                id="contato-msg"
                className="contact-input contact-textarea"
                rows={4}
                value={msg}
                onChange={(event) => setMsg(event.target.value)}
              />
            </div>
          </div>

          {erro ? (
            <p className="contact-erro" role="alert">{erro}</p>
          ) : null}

          <button type="submit" className="btn btn-gold contact-submit">Enviar no WhatsApp</button>
        </form>
      </div>
    </section>
  );
}
