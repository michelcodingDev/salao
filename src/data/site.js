// Dados editáveis do site. Troque os contatos e adicione fotos em public/images.
export const CONTACT = {
  whatsappNumber: "5500000000000", // DDI + DDD + número, só dígitos
  whatsappMessage: "Olá! Quero reservar um pacote para minha festa.",
  email: "eventos@salao.local",
};

export const ESPACO_ATRACOES = [
  {
    id: "salao",
    title: "Salão com jogos de mesas",
    selo: "Em todos os pacotes",
    description:
      "Mesas e cadeiras montadas para receber seus convidados, com toalhas e cobre-manchas inclusos.",
    src: "./images/espaco/salao.webp",
    accent: "var(--purple)",
  },
  {
    id: "piscina",
    title: "Piscina de bolinha",
    selo: "Em todos os pacotes",
    description:
      "Piscina de bolinhas colorida e segura, onde a criançada se joga entre uma atração e outra.",
    src: "./images/espaco/piscina.webp",
    accent: "var(--cyan)",
  },
  {
    id: "cama-elastica",
    title: "Cama elástica",
    selo: "Em todos os pacotes",
    description:
      "Cama elástica para gastar energia pulando alto — diversão garantida do começo ao fim.",
    src: "./images/espaco/cama-elastica.webp",
    accent: "var(--green)",
  },
  {
    id: "inflaveis",
    title: "Brinquedos infláveis",
    selo: "Intermediário e Premium",
    description:
      "Brinquedos infláveis coloridos que viram parque de diversões. No Intermediário, você escolhe 1.",
    src: "./images/espaco/inflaveis.webp",
    accent: "var(--orange)",
  },
  {
    id: "toboga",
    title: "Tobogã",
    selo: "Pacote Premium",
    description:
      "Descida em alta velocidade para repetir sem parar. Incluso no pacote Premium.",
    src: "./images/espaco/toboga.webp",
    accent: "var(--pink)",
  },
  {
    id: "futebol-sabao",
    title: "Futebol de sabão",
    selo: "Pacote Premium",
    description:
      "Partidas dentro de bolhas infláveis: trombada, risada e muita disputa. Incluso no Premium.",
    src: "./images/espaco/futebol-sabao.webp",
    accent: "var(--green)",
    credit: "Foto: Ninaras · CC BY 4.0",
    creditUrl: "https://commons.wikimedia.org/wiki/File:Bubble_Football_01.jpg",
  },
];

// Fotos e dados do cardápio da seção "Um buffet que faz a festa."
// Imagens baixadas do Pexels e servidas localmente em public/images/cardapio.
// `packages` segue o CARDÁPIOS.pdf: os itens de buffet entram nos 3 pacotes.
const TODOS_OS_PACOTES = ["basico", "intermediario", "premium"];

export const CARDAPIO_ITENS = [
  {
    id: "buffet",
    name: "Mesa de buffet completa",
    short: "Mesa de buffet",
    category: "Buffet",
    description:
      "Mesa farta e colorida, montada para os convidados se servirem à vontade durante toda a festa.",
    tags: ["Servido à vontade", "Incluso nos 3 pacotes"],
    packages: TODOS_OS_PACOTES,
    src: "./images/cardapio/buffet.jpg",
    accent: "var(--green)",
    icon: "prato",
  },
  {
    id: "frituras",
    name: "Frituras e salgadinhos",
    short: "Frituras",
    category: "Frituras",
    description:
      "Salgadinhos crocantes e batatas douradas, fritos na hora para chegar quentinhos à mesa.",
    tags: ["Feito na hora", "Incluso nos 3 pacotes"],
    packages: TODOS_OS_PACOTES,
    src: "./images/cardapio/frituras.jpg",
    accent: "var(--orange)",
    icon: "salgado",
  },
  {
    id: "hotdogs",
    name: "Hotdogs feitos na hora",
    short: "Hotdogs",
    category: "Hotdogs",
    description:
      "Pão macio, salsicha suculenta e os molhos que a criançada ama — montados na hora, do jeitinho de cada convidado.",
    tags: ["Montado na hora", "Incluso nos 3 pacotes"],
    packages: TODOS_OS_PACOTES,
    src: "./images/cardapio/hotdogs.jpg",
    accent: "var(--purple)",
    icon: "hotdog",
  },
  {
    id: "pipoca",
    name: "Pipoca",
    short: "Pipoca",
    category: "Pipoca",
    description:
      "Pipoca fresquinha, estourada na hora, para acompanhar a brincadeira e a sessão de cinema da festa.",
    tags: ["Hora do doce", "Incluso nos 3 pacotes"],
    packages: TODOS_OS_PACOTES,
    src: "./images/cardapio/pipoca.jpg",
    accent: "var(--cyan)",
    icon: "pipoca",
  },
  {
    id: "algodao",
    name: "Algodão doce",
    short: "Algodão doce",
    category: "Algodão doce",
    description:
      "Nuvens de açúcar coloridas, feitas na hora e entregues na mão — o ponto alto da hora do doce.",
    tags: ["Feito na hora", "Incluso nos 3 pacotes"],
    packages: TODOS_OS_PACOTES,
    src: "./images/cardapio/algodao.jpg",
    accent: "var(--green)",
    icon: "algodao",
  },
];

export const MOMENTOS_PHOTOS = [
  { src: "./images/momentos/zona-sul-torre.webp", label: "Torre de brinquedo", x: "4%", y: "7%", z: -80, r: "-7deg", l: "14rem", xm: "2%", ym: "1%", cor: "var(--orange)" },
  { src: "./images/momentos/zona-sul-brinquedo-giratorio.webp", label: "Brinquedo giratório", x: "79%", y: "6%", z: -160, r: "6deg", l: "14rem", xm: "53%", ym: "6%", cor: "var(--green)" },
  { src: "./images/momentos/zona-sul-cozinha-de-brinquedo.webp", label: "Cozinha de brinquedo", x: "10%", y: "38%", z: -380, r: "5deg", l: "12rem", xm: "5%", ym: "35%", cor: "var(--purple)" },
  { src: "./images/momentos/zona-sul-cama-elastica.webp", label: "Cama elástica", x: "76%", y: "36%", z: -470, r: "-5deg", l: "12rem", xm: "50%", ym: "40%", cor: "var(--pink)" },
  { src: "./images/momentos/zona-sul-air-game-e-brinquedao.webp", label: "Air game e brinquedão", x: "5%", y: "60%", z: 110, r: "6deg", l: "15rem", xm: "2%", ym: "69%", cor: "var(--cyan)" },
  { src: "./images/momentos/ipiranga-brinquedo-giratorio-2.webp", label: "Brinquedo giratório", x: "76%", y: "58%", z: 140, r: "-6deg", l: "15rem", xm: "53%", ym: "73%", cor: "var(--orange)" },
  { src: "./images/momentos/ipiranga-casinha.webp", label: "Casinha com carrinhos", x: "24%", y: "0%", z: -640, r: "-4deg", l: "11rem", xm: "0%", ym: "0%", cor: "var(--purple)" },
  { src: "./images/momentos/ipiranga-fazendinha.webp", label: "Fazendinha", x: "61%", y: "76%", z: -300, r: "4deg", l: "13rem", xm: "0%", ym: "0%", cor: "var(--green)" },
  { src: "./images/momentos/ipiranga-cozinha-de-brinquedo.webp", label: "Cozinha de brinquedo", x: "19%", y: "79%", z: -540, r: "-3deg", l: "12rem", xm: "0%", ym: "0%", cor: "var(--pink)" },
];

export const FAQ = [
  {
    q: "Para quantos convidados são os pacotes?",
    a: "Os pacotes atendem eventos de 30 a 60 convidados. Você escolhe a quantidade no seletor e o valor do pacote é atualizado.",
  },
  {
    q: "Qual a duração do evento?",
    a: "Até 4 horas de festa.",
  },
  {
    q: "Como funciona o pagamento?",
    a: "30% de entrada para reservar a data e o saldo até 5 dias antes do evento. Aceitamos dinheiro, PIX e cartão (com taxa da máquina).",
  },
  {
    q: "O que muda entre os pacotes?",
    a: "O Básico já inclui salão com jogos de mesas, buffet de frituras, hotdogs feitos na hora, serviço de garçom, piscina de bolinha, cama elástica, pipoca e algodão doce para todos os convidados. O Intermediário adiciona 1 brinquedo inflável à escolha e 1 monitor. O Premium adiciona tobogã, futebol de sabão e 2 monitores.",
  },
  {
    q: "Posso escolher o brinquedo inflável?",
    a: "No pacote Intermediário, sim: 1 brinquedo inflável à escolha entre as opções disponíveis no espaço.",
  },
  {
    q: "Como reservo uma data?",
    a: "Chame no WhatsApp com a data, o número de convidados e o pacote desejado. A reserva é confirmada com o pagamento da entrada de 30%.",
  },
];
