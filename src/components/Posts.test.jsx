import { describe, it, expect } from "vitest";
import { render, screen } from "@testing-library/react";
import Posts from "./Posts";

describe("Posts", () => {
  it("renderiza os posts com título e categoria", () => {
    render(<Posts />);

    expect(screen.getByText("Como funciona o Pacote Básico")).toBeInTheDocument();
    expect(screen.getByText("Básico, Intermediário ou Premium: qual a sua festa precisa?")).toBeInTheDocument();
    expect(screen.getByText("O buffet que faz a festa: frituras, hotdogs, pipoca e algodão")).toBeInTheDocument();
    expect(screen.getByText("Espaço da festa: piscina, cama elástica, tobogã e futebol")).toBeInTheDocument();
    expect(screen.getByText("Experiências: o que as famílias comentam nas festas")).toBeInTheDocument();
  });
});
