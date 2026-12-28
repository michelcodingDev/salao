import { describe, it, expect, vi } from "vitest";
import { render, screen } from "@testing-library/react";
import Plans from "./Plans";

vi.mock("../lib/SiteContext", () => ({
  useSite: () => ({
    packages: [
      {
        id: "basico",
        name: "Básico",
        tagline: "O essencial para a festa.",
        featured: false,
        accent: "#74bd0b",
        bg: "#eef7e5",
        prices: { 30: 1699, 40: 1899, 50: 2199, 60: 2299 },
        features: ["Salão com jogos de mesas"],
      },
      {
        id: "intermediario",
        name: "Intermediário",
        tagline: "Mais brincadeira para a casa.",
        featured: true,
        accent: "#b878f0",
        bg: "#f2e8ff",
        prices: { 30: 2199, 40: 2399, 50: 2599, 60: 2799 },
        features: ["Tudo do Básico"],
      },
      {
        id: "premium",
        name: "Premium",
        tagline: "A experiência máxima da festa.",
        featured: false,
        accent: "#ff88c0",
        bg: "#ffe8f2",
        prices: { 30: 2499, 40: 2699, 50: 2899, 60: 3199 },
        features: ["Tudo do Básico"],
      },
    ],
    contact: { whatsappNumber: "5500000000000", whatsappMessage: "Olá! Quero reservar um pacote." },
  }),
}));

describe("Plans", () => {
  it("renderiza os três pacotes (na grade e no carrossel)", () => {
    render(<Plans guests={30} onGuestsChange={() => undefined} />);

    expect(screen.getAllByText("Básico")).toHaveLength(2);
    expect(screen.getAllByText("Intermediário")).toHaveLength(2);
    expect(screen.getAllByText("Premium")).toHaveLength(2);
  });

  it("renderiza o seletor de convidados", () => {
    render(<Plans guests={30} onGuestsChange={() => undefined} />);

    expect(screen.getByRole("group", { name: "Selecionar número de convidados" })).toBeInTheDocument();
  });

  it("renderiza o carrossel mobile com um slide por página", () => {
    const { container } = render(<Plans guests={30} onGuestsChange={() => undefined} />);

    expect(container.querySelector(".plans-carousel")).toBeInTheDocument();
    expect(container.querySelectorAll(".plans-slide")).toHaveLength(3);
    expect(screen.getByText("1 de 3")).toBeInTheDocument();
    expect(screen.getByLabelText("Pacote anterior")).toBeDisabled();
    expect(screen.getByLabelText("Próximo pacote")).toBeEnabled();
  });
});
