// Posts do Salão de Festas — alimentados com o conteúdo acumulado nas
// fases anteriores (pacotes, buffet, espaço, depoimentos e FAQ).
// A gestão editorial completa fica a cargo do painel administrativo (TyroLabs).

const PEXELS = (id, width = 800) =>
  `https://images.pexels.com/photos/${id}/pexels-photo-${id}.jpeg?auto=compress&cs=tinysrgb&w=${width}`;

export const POSTS = [
  {
    id: "como-funciona-o-pacote-basico",
    title: "Como funciona o Pacote Básico",
    category: "Pacotes",
    date: "2026-12-01",
    image: PEXELS(31970807, 800),
    alt: "Mesa de buffet com frituras",
    excerpt: "Salão com jogos de mesas, buffet de frituras, hotdogs na hora, garçom, piscina e cama elástica: o essencial para a festa.",
    body: [
      "O Pacote Básico reúne o essencial para a festa: salão com jogos de mesas e toalhas com cobre-manchas, buffet de frituras de salgados e batatas, hotdogs feitos na hora, serviço de garçom, piscina de bolinha, cama elástica e pipoca com algodão doce para todos os convidados.",
      "Feito para festas de 30 a 60 convidados, com duração de até 4 horas. O valor do pacote é atualizado conforme o número de convidados escolhido no seletor da seção Planos.",
      "Para mais brincadeira, veja os pacotes Intermediário e Premium.",
    ],
  },
  {
    id: "escolha-do-pacote",
    title: "Básico, Intermediário ou Premium: qual a sua festa precisa?",
    category: "Pacotes",
    date: "2026-11-24",
    image: PEXELS(16935993, 800),
    alt: "Salão com jogos de mesas",
    excerpt: "Três formatos para festas de 30 a 60 convidados: o essencial, a brincadeira e a experiência máxima.",
    body: [
      "O Básico já inclui salão com jogos de mesas, buffet de frituras, hotdogs, garçom, piscina, cama elástica, pipoca e algodão doce para todos os convidados.",
      "O Intermediário adiciona 1 brinquedo inflável à escolha e 1 monitor.",
      "O Premium adiciona tobogã, futebol de sabão e 2 monitores. Todos os pacotes atendem de 30 a 60 convidados e até 4 horas de festa.",
    ],
  },
  {
    id: "buffet-que-faz-a-festa",
    title: "O buffet que faz a festa: frituras, hotdogs, pipoca e algodão",
    category: "Buffet",
    date: "2026-11-17",
    image: PEXELS(3993187, 800),
    alt: "Frituras e salgadinhos",
    excerpt: "Mesa de buffet farta, frituras crocantes, hotdogs montados na hora, pipoca fresca e nuvens de algodão doce.",
    body: [
      "A mesa de buffet é farta e colorida, montada para os convidados se servirem à vontade durante toda a festa.",
      "As frituras são crocantes e feitas na hora; os hotdogs são montados na hora do jeitinho de cada convidado; a pipoca é estourada na hora e o algodão doce são nuvens de açúcar coloridas.",
      "Incluso nos três pacotes para festas de 30 a 60 convidados.",
    ],
  },
  {
    id: "espaco-da-festa",
    title: "Espaço da festa: piscina, cama elástica, tobogã e futebol",
    category: "Espaço",
    date: "2026-11-10",
    image: PEXELS(16935913, 800),
    alt: "Salão",
    excerpt: "Piscina de bolinha, cama elástica, brinquedos infláveis, tobogã e futebol de sabão: a brincadeira que o Pacote Premium foi feito para ter.",
    body: [
      "O espaço do salão conta com piscina de bolinha, cama elástica, brinquedos infláveis, tobogã e futebol de sabão, entre jogos de mesas e equipamentos de recreação.",
      "No Pacote Intermediário, o brinquedo inflável é escolhido pela família; no Premium, incluem-se tobogã e futebol de sabão.",
      "A brincadeira é distribuída entre os convidados com monitores dedicados, de modo que a festa não para para a diversão.",
    ],
  },
  {
    id: "experiencias-das-familias",
    title: "Experiências: o que as famílias comentam nas festas",
    category: "Experiências",
    date: "2026-11-03",
    image: PEXELS(10477170, 800),
    alt: "Algodão doce",
    excerpt: "Depoimentos de famílias que fizeram a festa dos sonhos com a gente: comida, atendimento e brincadeira.",
    body: [
      "Nas festas de verdade, o que mais se comenta é a experiência: salgadinhos quentinhos, equipe de recreação super atenta, decoração com o tema da criança e um cardápio que agrada todos os paladares.",
      "Os depoimentos que recebemos destacam atendimento nota 1.000, cardápio requintado e uma organização que faz a festa rolar do início ao fim.",
      "Quer saber como a gente organiza tudo isso? Fale com a gente no WhatsApp e reserve a data.",
    ],
  },
];
