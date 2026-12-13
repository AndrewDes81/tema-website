<?php
$page_title = "TEMA | Lavorazioni metalliche su misura";
$page_description = "Infissi, arredi e lavorazioni speciali in acciaio, inox e corten. Scopri i progetti TEMA e richiedi una consulenza.";
include 'partials/header.php';
?>

        <!-- HERO HOME -->
        <section class="home-hero" aria-labelledby="home-hero-title">
            <div id="carouselTema" class="carousel slide" data-bs-ride="carousel"
                data-bs-interval="6000" aria-label="Progetti realizzati da TEMA">
                <div class="carousel-inner">

                    <div class="carousel-item active">
                        <img src="img/job1.webp" class="d-block w-100"
                            alt="Facciata con infissi in metallo e ampie vetrate">
                    </div>

                    <div class="carousel-item">
                        <img src="img/job2.webp" class="d-block w-100"
                            alt="Pergolato in corten inserito in uno spazio esterno">
                    </div>

                    <div class="carousel-item">
                        <img src="img/job3.webp" class="d-block w-100"
                            alt="Scala elicoidale con struttura metallica e gradini in legno">
                    </div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselTema"
                    data-bs-slide="prev" aria-label="Immagine precedente">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselTema"
                    data-bs-slide="next" aria-label="Immagine successiva">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
                <button type="button" id="carouselPlaybackToggle" class="carousel-playback-toggle"
                    aria-label="Metti in pausa la presentazione">
                    <i class="bi bi-pause-fill" aria-hidden="true"></i>
                </button>
            </div>

            <div class="home-hero-content">
                <div class="container">
                    <div class="home-hero-copy text-white">
                        <p class="home-hero-eyebrow text-uppercase mb-3">TEMA · Progetti e lavorazioni su misura</p>
                        <h1 id="home-hero-title" class="fw-bold">Il metallo, modellato sulle tue idee.</h1>
                        <p class="lead mt-3 mb-4">Infissi, arredi e lavorazioni speciali in acciaio, inox e corten.</p>
                        <div class="d-flex flex-column flex-sm-row gap-3">
                            <a href="portfolio.php" class="btn btn-light btn-lg">Scopri i progetti</a>
                            <a href="contatti.php" class="btn btn-outline-light btn-lg">Parliamo del tuo progetto</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVIZI -->
        <section id="servizi" class="py-5">
            <div class="container">
                <h2 class="text-center mb-5">I nostri servizi</h2>

                <div class="servizi-row">

                    <a href="infissi.php" class="service-box">
                        <h3 class="h5 text-uppercase">Infissi</h3>
                        <p>Soluzioni in acciaio e alluminio progettate con
                            attenzione a luminosità, isolamento e linee
                            essenziali.</p>
                    </a>

                    <a href="centinatura-profili.php" class="service-box">
                        <h3 class="h5 text-uppercase">Centinatura Profili</h3>
                        <p>Curvatura di profili metallici per realizzare forme
                            precise e soluzioni architettoniche su misura.</p>
                    </a>

                    <a href="design-arredo.php" class="service-box">
                        <h3 class="h5 text-uppercase">Design & Arredo</h3>
                        <p>Arredi e complementi in metallo su misura, combinati
                            con materiali pregiati per interni ed esterni.</p>
                    </a>

                    <a href="materiali-speciali.php" class="service-box">
                        <h3 class="h5 text-uppercase">Materiali Speciali</h3>
                        <p>Acciaio inox, corten e ottone: materiali e finiture
                            per realizzazioni dal carattere distintivo.</p>
                    </a>

                    <a href="progettazione-tecnica.php" class="service-box">
                        <h3 class="h5 text-uppercase">Progettazione Tecnica</h3>
                        <p>Sviluppiamo soluzioni tecniche su misura per
                            trasformare le idee in progetti realizzabili.</p>
                    </a>

                </div>
            </div>
        </section>

        <!-- PORTFOLIO HOME -->
        <section id="portfolio" class="py-5 bg-light">
            <div class="container">
                <h2 class="text-center mb-4">Lavori recenti</h2>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="portfolio-item shadow-sm">
                            <img src="img/job1.webp" class="img-fluid"
                                alt="Facciata con serramenti metallici e ampie vetrate">
                            <div class="p-3">
                                <h3 class="h5 text-uppercase">Infissi su misura</h3>
                                <p>Profili essenziali che valorizzano luce e trasparenza.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="portfolio-item shadow-sm">
                            <img src="img/job2.webp" class="img-fluid"
                                alt="Pergolato metallico in uno spazio esterno">
                            <div class="p-3">
                                <h3 class="h5 text-uppercase">Pergolato in
                                    corten</h3>
                                <p>Design moderno e resistente agli agenti
                                    atmosferici.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="portfolio-item shadow-sm">
                            <img src="img/job3.webp" class="img-fluid"
                                alt="Scala elicoidale con struttura metallica e gradini in legno">
                            <div class="p-3">
                                <h3 class="h5 text-uppercase">Scala elicoidale</h3>
                                <p>Una struttura curva con gradini in legno per uno spazio interno.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- INFORMAZIONI VERIFICABILI -->
        <section class="py-5" aria-labelledby="trust-heading">
            <div class="container">
                <div class="text-center mb-4">
                    <p class="home-hero-eyebrow text-uppercase mb-2">TEMA, in concreto</p>
                    <h2 id="trust-heading" class="fw-bold">Competenze, materiali e contatti chiari</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <a href="progettazione-tecnica.php" class="trust-card h-100">
                            <h3 class="h5 fw-bold">Progettazione tecnica</h3>
                            <p class="mb-0">Scopri disegni CAD, modelli 3D e scansione laser.</p>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="materiali-speciali.php" class="trust-card h-100">
                            <h3 class="h5 fw-bold">Materiali e finiture</h3>
                            <p class="mb-0">Consulta i campioni in acciaio inox, corten e ottone.</p>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="contatti.php" class="trust-card h-100">
                            <h3 class="h5 fw-bold">Sede e contatti diretti</h3>
                            <p class="mb-0">TEMA si trova in Zona Artigianale a Erchie (BR).</p>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA FINALE -->
        <section class="cta-final text-center text-white py-5">
            <div class="container">
                <h2 class="fw-bold">Hai un progetto in mente?</h2>
                <p class="lead">Realizziamo infissi e strutture in acciaio,
                    corten e inox su misura.</p>
                <a href="contatti.php"
                    class="btn btn-light btn-lg">Contattaci</a>
            </div>
        </section>

<?php include 'partials/footer.php';?>        
