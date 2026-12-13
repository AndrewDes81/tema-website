<?php
$page_title = "Portfolio | Progetti TEMA";
$page_description = "Scopri una selezione di progetti TEMA: infissi, arredi su misura, scale e lavorazioni metalliche. Contattaci per il tuo progetto.";
include 'partials/header.php';

$categories = [
    'infissi' => 'Infissi',
    'arredo' => 'Design & Arredo',
    'scale' => 'Scale',
    'progettazione' => 'Progettazione Tecnica',
    'lavorazioni' => 'Lavorazioni speciali',
];

$projects = [
    [
        'file' => 'arredo1.jpg',
        'category' => 'arredo',
        'title' => 'Banco reception curvo',
        'description' => 'Un arredo dal profilo avvolgente, integrato nell’ambiente e coordinato con le vetrine espositive.',
        'alt' => 'Banco reception curvo in metallo all’interno di uno spazio espositivo',
    ],
    [
        'file' => 'arredo2.jpg',
        'category' => 'arredo',
        'title' => 'Elemento metallico per esterni',
        'description' => 'Un elemento verticale dal disegno essenziale inserito in un contesto outdoor.',
        'alt' => 'Elemento verticale in metallo in un giardino mediterraneo',
    ],
    [
        'file' => 'arredo3.jpg',
        'category' => 'arredo',
        'title' => 'Chiusura per barbecue in muratura',
        'description' => 'Una soluzione metallica integrata nella struttura in pietra del barbecue.',
        'alt' => 'Chiusura metallica inserita in un barbecue in muratura',
    ],
    [
        'file' => 'infissi1.jpg',
        'category' => 'infissi',
        'title' => 'Serramenti ad arco',
        'description' => 'Infissi progettati per seguire le aperture ad arco dell’architettura esistente.',
        'alt' => 'Serramenti ad arco inseriti in una facciata in pietra',
    ],
    [
        'file' => 'infissi2.jpg',
        'category' => 'infissi',
        'title' => 'Cancello a lamelle',
        'description' => 'Una chiusura dal disegno lineare coordinata con l’ingresso e il contesto architettonico.',
        'alt' => 'Cancello metallico a lamelle e porta ad arco',
    ],
    [
        'file' => 'infissi3.jpg',
        'category' => 'infissi',
        'title' => 'Schermature metalliche in facciata',
        'description' => 'Un rivestimento dal forte carattere materico che definisce il prospetto dell’edificio.',
        'alt' => 'Facciata contemporanea con schermature metalliche',
    ],
    [
        'file' => 'infissi4.png',
        'category' => 'infissi',
        'title' => 'Portone a doppia anta ad arco',
        'description' => 'Un ingresso su misura con finitura scura e dettagli decorativi, integrato in una facciata in pietra.',
        'alt' => 'Portone d’ingresso a doppia anta con finitura scura in un’apertura ad arco su facciata in pietra',
    ],
    [
        'file' => 'progetto1.webp',
        'category' => 'progettazione',
        'title' => 'Studio tecnico di un componente',
        'description' => 'Disegno CAD con viste in sezione e dettagli quotati per lo sviluppo del componente.',
        'alt' => 'Disegno CAD di un componente meccanico con sezioni e quote',
    ],
    [
        'file' => 'progetto2.webp',
        'category' => 'progettazione',
        'title' => 'Elaborato tecnico per un cancello',
        'description' => 'Prospetto e dettagli costruttivi raccolti in una tavola tecnica.',
        'alt' => 'Tavola tecnica quotata di un cancello metallico',
    ],
    [
        'file' => 'progetto3.jpeg',
        'category' => 'progettazione',
        'title' => 'Modello 3D di una struttura industriale',
        'description' => 'Vista tridimensionale di una struttura metallica multipiano con scale, passerelle e parapetti.',
        'alt' => 'Modello CAD tridimensionale di una struttura industriale con scale, passerelle e parapetti',
    ],
    [
        'file' => 'progetto4.jpeg',
        'category' => 'progettazione',
        'title' => 'Elaborato tecnico di struttura metallica',
        'description' => 'Viste multiple di una struttura in acciaio che documentano configurazione, accessi e livelli.',
        'alt' => 'Tavola tecnica con viste di una struttura metallica multipiano e dei suoi percorsi di accesso',
    ],
    [
        'file' => 'scalaModerna.webp',
        'category' => 'scale',
        'title' => 'Scala interna dal design contemporaneo',
        'description' => 'Una composizione di linee essenziali e finiture calde integrata nell’ambiente.',
        'alt' => 'Scala interna contemporanea con finiture metalliche e toni caldi',
    ],
    [
        'file' => 'scalaModerna1.webp',
        'category' => 'scale',
        'title' => 'Scala interna con pedate chiare',
        'description' => 'Un disegno leggero con pedate chiare, parapetto essenziale e illuminazione integrata.',
        'alt' => 'Scala interna con pedate chiare e parapetto a elementi verticali',
    ],
    [
        'file' => 'scalaModernaNatura.webp',
        'category' => 'scale',
        'title' => 'Scala e passerella nel paesaggio',
        'description' => 'Un percorso metallico che segue il profilo naturale dell’area esterna.',
        'alt' => 'Scala e passerella metallica inserite in un paesaggio roccioso',
    ],
    [
        'file' => 'scala2.webp',
        'category' => 'lavorazioni',
        'title' => 'Componente tubolare con flange',
        'description' => 'Dettaglio di un elemento metallico con flange e giunzioni lavorate.',
        'alt' => 'Componente tubolare in acciaio con flange di collegamento',
    ],
];

$escape = static function ($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};
?>

<!-- INTRODUZIONE -->
<header class="portfolio-header py-5 text-center">
    <div class="container">
        <p class="portfolio-eyebrow text-uppercase mb-2">Progetti e realizzazioni</p>
        <h1 class="fw-bold text-uppercase">Portfolio</h1>
        <p class="lead text-muted mb-0">Una selezione di lavorazioni, arredi e soluzioni progettate su misura.</p>
    </div>
</header>

<!-- FILTRI -->
<nav class="container mb-4" aria-label="Filtra i progetti per categoria">
    <div class="portfolio-filters">
        <button type="button" class="btn btn-outline-dark filter-btn active" data-filter="all" aria-pressed="true">Tutti</button>
        <?php foreach ($categories as $key => $label): ?>
            <button type="button" class="btn btn-outline-dark filter-btn" data-filter="<?= $escape($key) ?>" aria-pressed="false">
                <?= $escape($label) ?>
            </button>
        <?php endforeach; ?>
    </div>
</nav>

<!-- GALLERIA -->
<section id="portfolio-section" class="py-2" aria-label="Progetti TEMA">
    <div class="container">
        <div class="row g-4 portfolio-row">
            <?php foreach ($projects as $project): ?>
                <?php
                $imagePath = 'img/Portfolio/' . $project['file'];
                $categoryLabel = $categories[$project['category']];
                ?>
                <div class="col-md-6 col-lg-4 portfolio-col" data-category="<?= $escape($project['category']) ?>">
                    <article class="portfolio-card h-100">
                        <button
                            type="button"
                            class="portfolio-image-button portfolio-img"
                            data-img="<?= $escape($imagePath) ?>"
                            data-cat="<?= $escape($project['category']) ?>"
                            data-title="<?= $escape($project['title']) ?>"
                            data-category-label="<?= $escape($categoryLabel) ?>"
                            aria-label="Ingrandisci: <?= $escape($project['title']) ?>">
                            <img
                                src="<?= $escape($imagePath) ?>"
                                class="portfolio-image"
                                alt="<?= $escape($project['alt']) ?>"
                                loading="lazy"
                                decoding="async">
                            <span class="portfolio-image-hint" aria-hidden="true">Ingrandisci <i class="bi bi-arrows-fullscreen"></i></span>
                        </button>
                        <div class="portfolio-card-body">
                            <p class="portfolio-category mb-2"><?= $escape($categoryLabel) ?></p>
                            <h2 class="h5 fw-bold mb-2"><?= $escape($project['title']) ?></h2>
                            <p class="text-muted mb-0"><?= $escape($project['description']) ?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-final text-center text-white py-5 mt-5">
    <div class="container">
        <h2 class="fw-bold">Hai un progetto in mente?</h2>
        <p class="lead">Contattaci per una consulenza o un preventivo personalizzato.</p>
        <a href="contatti.php" class="btn btn-light btn-lg">Parliamone</a>
    </div>
</section>

<!-- ANTEPRIMA IMMAGINI -->
<div class="modal fade" id="imgModal" tabindex="-1" aria-labelledby="portfolioModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark border-0 position-relative">
            <h2 class="visually-hidden" id="portfolioModalTitle">Anteprima del progetto</h2>
            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Chiudi anteprima" style="z-index: 2;"></button>
            <div class="modal-body p-0 d-flex justify-content-center align-items-center position-relative" style="height: 80vh;">
                <p id="modalInfo" class="portfolio-modal-info position-absolute top-0 start-50 translate-middle-x text-white py-2 px-3 rounded" role="status" aria-live="polite"></p>
                <button type="button" id="prevBtn" class="btn btn-light position-absolute top-50 start-0 translate-middle-y ms-2" aria-label="Progetto precedente" style="z-index: 1;">‹</button>
                <img id="modalImage" src="" class="portfolio-modal-image" alt="">
                <button type="button" id="nextBtn" class="btn btn-light position-absolute top-50 end-0 translate-middle-y me-2" aria-label="Progetto successivo" style="z-index: 1;">›</button>
            </div>
        </div>
    </div>
</div>

<script src="js/portfolio.js?v=2"></script>

<?php include 'partials/footer.php'; ?>
