<?php

namespace Database\Seeders;

use App\Models\Attraction;
use App\Models\Faq;
use App\Models\GalleryPhoto;
use App\Models\MenuItem;
use App\Models\Package;
use App\Models\PackageFeature;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\Video;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Seed the initial content used by the landing site.
     */
    public function run(): void
    {
        Attraction::query()->delete();
        MenuItem::query()->delete();
        GalleryPhoto::query()->delete();
        PackageFeature::query()->delete();
        Package::query()->delete();
        Testimonial::query()->delete();
        Faq::query()->delete();
        SiteSetting::query()->delete();

        // Fotos e atrações do slider do Espaço
        Attraction::create([
            'title' => 'Salão com jogos de mesas',
            'selo' => 'Em todos os pacotes',
            'description' => 'Mesas e cadeiras montadas para receber seus convidados, com toalhas e cobre-manchas inclusos.',
            'accent' => 'var(--purple)',
            'image' => 'images/espaco/salao.webp',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        Attraction::create([
            'title' => 'Piscina de bolinha',
            'selo' => 'Em todos os pacotes',
            'description' => 'Piscina de bolinhas colorida e segura, onde a criançada se joga entre uma atração e outra.',
            'accent' => 'var(--cyan)',
            'image' => 'images/espaco/piscina.webp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Attraction::create([
            'title' => 'Cama elástica',
            'selo' => 'Em todos os pacotes',
            'description' => 'Cama elástica para gastar energia pulando alto — diversão garantida do começo ao fim.',
            'accent' => 'var(--green)',
            'image' => 'images/espaco/cama-elastica.webp',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Attraction::create([
            'title' => 'Brinquedos infláveis',
            'selo' => 'Intermediário e Premium',
            'description' => 'Brinquedos infláveis coloridos que viram parque de diversões. No Intermediário, você escolhe 1.',
            'accent' => 'var(--orange)',
            'image' => 'images/espaco/inflaveis.webp',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        Attraction::create([
            'title' => 'Tobogã',
            'selo' => 'Pacote Premium',
            'description' => 'Descida em alta velocidade para repetir sem parar. Incluso no pacote Premium.',
            'accent' => 'var(--pink)',
            'image' => 'images/espaco/toboga.webp',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        Attraction::create([
            'title' => 'Futebol de sabão',
            'selo' => 'Pacote Premium',
            'description' => 'Partidas dentro de bolhas infláveis: trombada, risada e muita disputa. Incluso no Premium.',
            'accent' => 'var(--green)',
            'credit' => 'Foto: Ninaras · CC BY 4.0',
            'credit_url' => 'https://commons.wikimedia.org/wiki/File:Bubble_Football_01.jpg',
            'image' => 'images/espaco/futebol-sabao.webp',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        // Fotos da galeria / mural "Momentos que viram lembrança"
        GalleryPhoto::create([
            'image' => 'images/momentos/zona-sul-torre.webp',
            'label' => 'Torre de brinquedo',
            'position_x' => 4,
            'position_y' => 7,
            'depth_z' => -80,
            'rotation' => -7,
            'width' => 14,
            'mobile_x' => 2,
            'mobile_y' => 1,
            'color' => 'var(--orange)',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        GalleryPhoto::create([
            'image' => 'images/momentos/zona-sul-brinquedo-giratorio.webp',
            'label' => 'Brinquedo giratório',
            'position_x' => 79,
            'position_y' => 6,
            'depth_z' => -160,
            'rotation' => 6,
            'width' => 14,
            'mobile_x' => 53,
            'mobile_y' => 6,
            'color' => 'var(--green)',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        GalleryPhoto::create([
            'image' => 'images/momentos/zona-sul-cozinha-de-brinquedo.webp',
            'label' => 'Cozinha de brinquedo',
            'position_x' => 10,
            'position_y' => 38,
            'depth_z' => -380,
            'rotation' => 5,
            'width' => 12,
            'mobile_x' => 5,
            'mobile_y' => 35,
            'color' => 'var(--purple)',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        GalleryPhoto::create([
            'image' => 'images/momentos/zona-sul-cama-elastica.webp',
            'label' => 'Cama elástica',
            'position_x' => 76,
            'position_y' => 36,
            'depth_z' => -470,
            'rotation' => -5,
            'width' => 12,
            'mobile_x' => 50,
            'mobile_y' => 40,
            'color' => 'var(--pink)',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        GalleryPhoto::create([
            'image' => 'images/momentos/zona-sul-air-game-e-brinquedao.webp',
            'label' => 'Air game e brinquedão',
            'position_x' => 5,
            'position_y' => 60,
            'depth_z' => 110,
            'rotation' => 6,
            'width' => 15,
            'mobile_x' => 2,
            'mobile_y' => 69,
            'color' => 'var(--cyan)',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        GalleryPhoto::create([
            'image' => 'images/momentos/ipiranga-brinquedo-giratorio-2.webp',
            'label' => 'Brinquedo giratório',
            'position_x' => 76,
            'position_y' => 58,
            'depth_z' => 140,
            'rotation' => -6,
            'width' => 15,
            'mobile_x' => 53,
            'mobile_y' => 73,
            'color' => 'var(--orange)',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        GalleryPhoto::create([
            'image' => 'images/momentos/ipiranga-casinha.webp',
            'label' => 'Casinha com carrinhos',
            'position_x' => 24,
            'position_y' => 0,
            'depth_z' => -640,
            'rotation' => -4,
            'width' => 11,
            'mobile_x' => 0,
            'mobile_y' => 0,
            'color' => 'var(--purple)',
            'sort_order' => 6,
            'is_active' => true,
        ]);

        GalleryPhoto::create([
            'image' => 'images/momentos/ipiranga-fazendinha.webp',
            'label' => 'Fazendinha',
            'position_x' => 61,
            'position_y' => 76,
            'depth_z' => -300,
            'rotation' => 4,
            'width' => 13,
            'mobile_x' => 0,
            'mobile_y' => 0,
            'color' => 'var(--green)',
            'sort_order' => 7,
            'is_active' => true,
        ]);

        GalleryPhoto::create([
            'image' => 'images/momentos/ipiranga-cozinha-de-brinquedo.webp',
            'label' => 'Cozinha de brinquedo',
            'position_x' => 19,
            'position_y' => 79,
            'depth_z' => -540,
            'rotation' => -3,
            'width' => 12,
            'mobile_x' => 0,
            'mobile_y' => 0,
            'color' => 'var(--pink)',
            'sort_order' => 8,
            'is_active' => true,
        ]);

        // Itens do cardápio ("Um buffet que faz a festa.")
        $todosOsPacotes = ['basico', 'intermediario', 'premium'];

        MenuItem::create([
            'name' => 'Mesa de buffet completa',
            'short_name' => 'Mesa de buffet',
            'category' => 'Buffet',
            'description' => 'Mesa farta e colorida, montada para os convidados se servirem à vontade durante toda a festa.',
            'tags' => ['Servido à vontade', 'Incluso nos 3 pacotes'],
            'icon' => 'prato',
            'accent' => 'var(--green)',
            'image' => 'images/cardapio/buffet.jpg',
            'packages' => $todosOsPacotes,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        MenuItem::create([
            'name' => 'Frituras e salgadinhos',
            'short_name' => 'Frituras',
            'category' => 'Frituras',
            'description' => 'Salgadinhos crocantes e batatas douradas, fritos na hora para chegar quentinhos à mesa.',
            'tags' => ['Feito na hora', 'Incluso nos 3 pacotes'],
            'icon' => 'salgado',
            'accent' => 'var(--orange)',
            'image' => 'images/cardapio/frituras.jpg',
            'packages' => $todosOsPacotes,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        MenuItem::create([
            'name' => 'Hotdogs feitos na hora',
            'short_name' => 'Hotdogs',
            'category' => 'Hotdogs',
            'description' => 'Pão macio, salsicha suculenta e os molhos que a criançada ama — montados na hora, do jeitinho de cada convidado.',
            'tags' => ['Montado na hora', 'Incluso nos 3 pacotes'],
            'icon' => 'hotdog',
            'accent' => 'var(--purple)',
            'image' => 'images/cardapio/hotdogs.jpg',
            'packages' => $todosOsPacotes,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        MenuItem::create([
            'name' => 'Pipoca',
            'short_name' => 'Pipoca',
            'category' => 'Pipoca',
            'description' => 'Pipoca fresquinha, estourada na hora, para acompanhar a brincadeira e a sessão de cinema da festa.',
            'tags' => ['Hora do doce', 'Incluso nos 3 pacotes'],
            'icon' => 'pipoca',
            'accent' => 'var(--cyan)',
            'image' => 'images/cardapio/pipoca.jpg',
            'packages' => $todosOsPacotes,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        MenuItem::create([
            'name' => 'Algodão doce',
            'short_name' => 'Algodão doce',
            'category' => 'Algodão doce',
            'description' => 'Nuvens de açúcar coloridas, feitas na hora e entregues na mão — o ponto alto da hora do doce.',
            'tags' => ['Feito na hora', 'Incluso nos 3 pacotes'],
            'icon' => 'algodao',
            'accent' => 'var(--green)',
            'image' => 'images/cardapio/algodao.jpg',
            'packages' => $todosOsPacotes,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        // Pacotes (planos)
        $packageBasico = Package::create([
            'name' => 'Básico',
            'slug' => 'basico',
            'tagline' => 'O essencial para a festa.',
            'accent' => '#74bd0b',
            'bg' => '#eef7e5',
            'featured' => false,
            'prices' => [30 => 1699, 40 => 1899, 50 => 2199, 60 => 2299],
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $packageIntermediario = Package::create([
            'name' => 'Intermediário',
            'slug' => 'intermediario',
            'tagline' => 'Mais brincadeira para a casa.',
            'accent' => '#b878f0',
            'bg' => '#f2e8ff',
            'featured' => true,
            'prices' => [30 => 2199, 40 => 2399, 50 => 2599, 60 => 2799],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $packagePremium = Package::create([
            'name' => 'Premium',
            'slug' => 'premium',
            'tagline' => 'A experiência máxima da festa.',
            'accent' => '#ff6fae',
            'bg' => '#ffe3ef',
            'featured' => false,
            'prices' => [30 => 2499, 40 => 2699, 50 => 2899, 60 => 3199],
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // Features dos pacotes
        PackageFeature::create([
            'package_id' => $packageBasico->id,
            'text' => 'Salão com jogos de mesas e toalhas com cobre-manchas',
            'sort_order' => 0,
        ]);

        PackageFeature::create([
            'package_id' => $packageBasico->id,
            'text' => 'Buffet de frituras de salgados e batatas',
            'sort_order' => 1,
        ]);

        PackageFeature::create([
            'package_id' => $packageBasico->id,
            'text' => 'Hotdogs feitos na hora',
            'sort_order' => 2,
        ]);

        PackageFeature::create([
            'package_id' => $packageBasico->id,
            'text' => 'Serviço de garçom',
            'sort_order' => 3,
        ]);

        PackageFeature::create([
            'package_id' => $packageBasico->id,
            'text' => 'Piscina de bolinha',
            'sort_order' => 4,
        ]);

        PackageFeature::create([
            'package_id' => $packageBasico->id,
            'text' => 'Cama elástica',
            'sort_order' => 5,
        ]);

        PackageFeature::create([
            'package_id' => $packageBasico->id,
            'text' => 'Serviço de pipoca e algodão doce para todos os convidados',
            'sort_order' => 6,
        ]);

        PackageFeature::create([
            'package_id' => $packageIntermediario->id,
            'text' => 'Tudo do Básico',
            'sort_order' => 0,
        ]);

        PackageFeature::create([
            'package_id' => $packageIntermediario->id,
            'text' => '1 brinquedo inflável à escolha (entre as opções do espaço)',
            'sort_order' => 1,
        ]);

        PackageFeature::create([
            'package_id' => $packageIntermediario->id,
            'text' => '1 monitor incluso',
            'sort_order' => 2,
        ]);

        PackageFeature::create([
            'package_id' => $packagePremium->id,
            'text' => 'Tudo do Básico',
            'sort_order' => 0,
        ]);

        PackageFeature::create([
            'package_id' => $packagePremium->id,
            'text' => 'Tobogã',
            'sort_order' => 1,
        ]);

        PackageFeature::create([
            'package_id' => $packagePremium->id,
            'text' => 'Futebol de sabão',
            'sort_order' => 2,
        ]);

        PackageFeature::create([
            'package_id' => $packagePremium->id,
            'text' => '2 monitores inclusos',
            'sort_order' => 3,
        ]);

        // Depoimentos
        Testimonial::create([
            'name' => 'Patrícia MF',
            'role' => 'Mãe',
            'text' => 'A festa de comemoração dos 6 aninhos da nossa filha foi sensacional! Atendimento excelente, equipe de recreação muito divertida, o parabéns foi lindo e o cardápio delicioso e requintado — todos os convidados elogiaram a festa! A decoração com o tema favorito dela estava um espetáculo! Agradecemos por toda a atenção e carinho que tiveram conosco!',
            'rating' => 5,
            'source' => 'Google',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        Testimonial::create([
            'name' => 'Thais Saraiva',
            'role' => 'Mãe',
            'text' => 'Nossa experiência em festa infantil foi maravilhosa. Todos da equipe super atenciosos. Comida, bebida, variedade e tudo muito gostoso. Casa com ótimo espaço e estacionamento. Excelente!',
            'rating' => 5,
            'source' => 'Google',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Testimonial::create([
            'name' => 'Jéssica Vaz',
            'role' => 'Mãe',
            'text' => 'Tudo foi muito perfeito! Comida maravilhosa, os convidados elogiaram muito e nós adoramos. Local espaçoso, com brinquedos e atividades que toda a família pode participar. Organização incrível. Muito obrigada por todo carinho com nossa família, convidados e nossa princesa. Ela amou demais e isso não tem preço.',
            'rating' => 5,
            'source' => 'Google',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Testimonial::create([
            'name' => 'Miguel Meirelles',
            'role' => 'Pai',
            'text' => 'Excelente casa de festas infantil, bem ampla, com ótimos brinquedos, muito bom cardápio, tem estacionamento na frente e ao lado. A criançada se diverte muitoooo. Bom atendimento.',
            'rating' => 5,
            'source' => 'Google',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        Testimonial::create([
            'name' => 'Bergson Ribas',
            'role' => 'Pai',
            'text' => 'A melhor escolha que fizemos foi fazer a festa do nosso filho aqui. Estava tudo excelente: comida, equipe de monitores, pré e pós-festa — desta forma não se encontra em qualquer lugar. Tivemos uma grata e excelente surpresa na festa do nosso filho. Recomendo muito.',
            'rating' => 5,
            'source' => 'Google',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        Testimonial::create([
            'name' => 'Simone Funchal',
            'role' => 'Mãe',
            'text' => 'Foi perfeita em tudo. O atendimento é nota 1.000, os garçons e recreacionistas super atenciosos e preocupados com todos os convidados. O serviço perfeito, salgadinhos quentinhos, bebidas geladas. Para as crianças foi uma festa inesquecível, algumas ficaram dias falando da mesma. Super recomendo.',
            'rating' => 5,
            'source' => 'Google',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        // FAQ
        Faq::create([
            'question' => 'Para quantos convidados são os pacotes?',
            'answer' => 'Os pacotes atendem eventos de 30 a 60 convidados. Você escolhe a quantidade no seletor e o valor do pacote é atualizado.',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        Faq::create([
            'question' => 'Qual a duração do evento?',
            'answer' => 'Até 4 horas de festa.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Faq::create([
            'question' => 'Como funciona o pagamento?',
            'answer' => '30% de entrada para reservar a data e o saldo até 5 dias antes do evento. Aceitamos dinheiro, PIX e cartão (com taxa da máquina).',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Faq::create([
            'question' => 'O que muda entre os pacotes?',
            'answer' => 'O Básico já inclui salão com jogos de mesas, buffet de frituras, hotdogs feitos na hora, serviço de garçom, piscina de bolinha, cama elástica, pipoca e algodão doce para todos os convidados. O Intermediário adiciona 1 brinquedo inflável à escolha e 1 monitor. O Premium adiciona tobogã, futebol de sabão e 2 monitores.',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        Faq::create([
            'question' => 'Posso escolher o brinquedo inflável?',
            'answer' => 'No pacote Intermediário, sim: 1 brinquedo inflável à escolha entre as opções disponíveis no espaço.',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        Faq::create([
            'question' => 'Como reservo uma data?',
            'answer' => 'Chame no WhatsApp com a data, o número de convidados e o pacote desejado. A reserva é confirmada com o pagamento da entrada de 30%.',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        // Configurações
        SiteSetting::create(['key' => 'whatsapp_number', 'value' => '5500000000000']);
        SiteSetting::create(['key' => 'whatsapp_message', 'value' => 'Olá! Quero reservar um pacote para minha festa.']);
        SiteSetting::create(['key' => 'email', 'value' => 'eventos@salao.local']);

        // Vídeos
        Video::create([
            'title' => 'Salão com jogos de mesas',
            'subtitle' => 'Espaço completo para sua festa',
            'src' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'type' => 'youtube',
            'cover' => './images/espaco/salao.webp',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        Video::create([
            'title' => 'Piscina de bolinha',
            'subtitle' => 'Diversão para a criançada',
            'src' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'type' => 'youtube',
            'cover' => './images/espaco/piscina.webp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Video::create([
            'title' => 'Cama elástica',
            'subtitle' => 'Pule e se divirta',
            'src' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'type' => 'youtube',
            'cover' => './images/espaco/cama-elastica.webp',
            'sort_order' => 2,
            'is_active' => true,
        ]);
    }
}
