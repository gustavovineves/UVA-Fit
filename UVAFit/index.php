<?php
$pageTitle = 'UVA Fit | Início';
include 'includes/config.php';

$services = [
    [
        'title' => 'Treinamento Personalizado',
        'text' => 'Planos pensados para emagrecimento, hipertrofia, condicionamento físico e qualidade de vida.',
        'image' => 'assets/img/treinamento.jpg'
    ],
    [
        'title' => 'Acompanhamento Individual',
        'text' => 'Evolução monitorada com metas realistas, ajustes de treino e orientação contínua.',
        'image' => 'assets/img/acompanhamento.jpg'
    ],
    [
        'title' => 'Treino Presencial e Online',
        'text' => 'Atendimento flexível para alunos que desejam treinar na academia, em casa ou ao ar livre.',
        'image' => 'assets/img/treino-online.jpg'
    ]
];

$differentials = [
    'Avaliação inicial com foco em objetivos reais',
    'Metodologia dinâmica e motivadora',
    'Treinos adaptados ao seu nível',
    'Ambiente moderno e acolhedor'
];

include 'includes/header.php';
?>

<main>
    <section class="hero hero-index">
        <div class="container hero-grid">
            <div class="hero-text">
                <p class="eyebrow">TREINE COM PROPÓSITO</p>
                <h1>Transforme sua rotina com energia, foco e acompanhamento profissional.</h1>
                <p>
                    A UVA Fit une academia e personal trainer em uma proposta moderna, humana e motivadora.
                    Aqui, cada treino é pensado para desenvolver saúde, disciplina e resultados consistentes.
                </p>
                <div class="hero-actions">
                    <a href="servicos.php" class="btn btn-primary">Conhecer serviços</a>
                    <a href="contato.php" class="btn btn-outline">Falar com a equipe</a>
                </div>
            </div>

            <div class="hero-card" aria-label="Destaque da academia">
                <h2>Seu objetivo, nosso plano</h2>
                <p>
                    Seja para ganhar condicionamento, melhorar a autoestima ou iniciar uma vida mais ativa,
                    a UVA Fit oferece uma experiência completa para quem quer sair do comum.
                </p>
                <span class="card-badge">ACADEMIA + PERSONAL</span>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">APRESENTAÇÃO DOS SERVIÇOS</p>
                <h2>O que você encontra na UVA Fit</h2>
            </div>

            <div class="cards-grid">
                <?php foreach ($services as $service): ?>
                    <article class="info-card">
                        <img src="<?php echo htmlspecialchars($service['image']); ?>" alt="<?php echo htmlspecialchars($service['title']); ?>">
                        <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                        <p><?php echo htmlspecialchars($service['text']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section-highlight">
        <div class="container highlight-grid">
            <article>
                <p class="eyebrow">DIFERENCIAL</p>
                <h2>Uma proposta diferente e interessante para o seu trabalho</h2>
                <p>
                    Em vez de um site genérico de academia, a UVA Fit apresenta uma identidade mais atual,
                    com linguagem direta, visual limpo e foco na experiência do aluno.
                </p>
            </article>

            <aside class="feature-box">
                <ul>
                    <?php foreach ($differentials as $item): ?>
                        <li><?php echo htmlspecialchars($item); ?></li>
                    <?php endforeach; ?>
                </ul>
            </aside>
        </div>
    </section>

    <section class="section">
        <div class="container cta-box">
            <div>
                <p class="eyebrow">COMECE AGORA</p>
                <h2>Disciplina, saúde e resultado em um só lugar.</h2>
            </div>
            <a href="contato.php" class="btn btn-primary">Agendar contato</a>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>