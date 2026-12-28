import { GUEST_TIERS } from "../data/packages";

// Seletor de convidados dos pacotes. O valor escolhido aparece por extenso no
// topo ("50 convidados") e o controle segmentado tem uma coluna por faixa —
// mesma largura em qualquer tela, sem quebra de linha.
export default function GuestsPicker({ guests, onChange }) {
  return (
    <div className="guests-picker" role="group" aria-label="Selecionar número de convidados">
      <div className="guests-topo">
        <span className="guests-rotulo" aria-hidden="true">Convidados</span>
        <p className="guests-atual" aria-live="polite">
          <strong>{guests}</strong>
          <span>convidados</span>
        </p>
      </div>

      <div className="guests-trilho">
        {GUEST_TIERS.map((tier) => (
          <button
            key={tier}
            type="button"
            className="guests-pill"
            aria-pressed={guests === tier}
            aria-label={`${tier} convidados`}
            onClick={() => onChange(tier)}
          >
            {tier}
          </button>
        ))}
      </div>
    </div>
  );
}
