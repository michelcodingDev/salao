export const GUEST_TIERS = [30, 40, 50, 60];

export const PACKAGES = [
  {
    id: "basico",
    name: "Básico",
    tagline: "O essencial para a festa.",
    featured: false,
    accent: "#74bd0b",
    bg: "#eef7e5",
    prices: {
      30: 1699,
      40: 1899,
      50: 2199,
      60: 2299,
    },
    features: [
      "Salão com jogos de mesas e toalhas com cobre-manchas",
      "Buffet de frituras de salgados e batatas",
      "Hotdogs feitos na hora",
      "Serviço de garçom",
      "Piscina de bolinha",
      "Cama elástica",
      "Serviço de pipoca e algodão doce para todos os convidados",
    ],
  },
  {
    id: "intermediario",
    name: "Intermediário",
    tagline: "Mais brincadeira para a casa.",
    featured: true,
    accent: "#b878f0",
    bg: "#f2e8ff",
    prices: {
      30: 2199,
      40: 2399,
      50: 2599,
      60: 2799,
    },
    features: [
      "Tudo do Básico",
      "1 brinquedo inflável à escolha (entre as opções do espaço)",
      "1 monitor incluso",
    ],
  },
  {
    id: "premium",
    name: "Premium",
    tagline: "A experiência máxima da festa.",
    featured: false,
    accent: "#ff88c0",
    bg: "#ffe8f2",
    prices: {
      30: 2499,
      40: 2699,
      50: 2899,
      60: 3199,
    },
    features: [
      "Tudo do Básico",
      "Tobogã",
      "Futebol de sabão",
      "2 monitores inclusos",
    ],
  },
];

export function formatPrice(value) {
  if (value === undefined || value === null || value === "") return "R$ 0,00";
  const amount = Number(value);
  if (!Number.isFinite(amount)) return "R$ 0,00";
  return amount.toLocaleString("pt-BR", {
    style: "currency",
    currency: "BRL",
  });
}
