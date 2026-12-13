import { GUEST_TIERS } from "../data/packages";

export default function GuestsPicker({ guests, onChange }) {
  return (
    <div className="guests-picker" role="group" aria-label="Selecionar número de convidados">
      <span>Convidados:</span>
      {GUEST_TIERS.map((tier) => (
        <button
          key={tier}
          type="button"
          className="guests-pill"
          aria-pressed={guests === tier}
          onClick={() => onChange(tier)}
        >
          {tier}
        </button>
      ))}
    </div>
  );
}
