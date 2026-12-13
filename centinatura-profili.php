<?php
$page_title = "Centinatura Profili Metallici | TEMA";
$page_description = "Centinatura di profili tubolari, piatti e strutturali in acciaio, inox e corten, con raggi definiti dal progetto.";
include 'partials/header.php'; ?>

    <!-- HERO TITOLO -->
    <header class="py-5 mt-4">
        <div class="container text-center">
            <h1 class="fw-bold text-uppercase">Centinatura Profili</h1>
            <p class="lead">Profili curvati su misura, con raggi definiti dal
                progetto e lavorazioni in acciaio, inox e corten.</p>
        </div>
    </header>
    <section class="py-4 bg-light border-bottom">
        <div class="container">
            <div class="d-flex flex-wrap gap-3 justify-content-center service-menu">

                <a href="infissi.php" class="service-link">
                    <i class="bi bi-door-closed me-2"></i> Infissi
                </a>

                <a href="centinatura-profili.php" class="service-link active-service">
                    <i class="bi bi-bounding-box-circles me-2"></i> Centinatura
                    Profili
                </a>

                <a href="materiali-speciali.php" class="service-link">
                    <i class="bi bi-layers-half me-2"></i> Materiali
                    Speciali
                </a>

                <a href="design-arredo.php" class="service-link">
                    <i class="bi bi-brush me-2"></i> Design & Arredo
                </a>

                <a href="progettazione-tecnica.php" class="service-link">
                    <i class="bi bi-gear-wide-connected me-2"></i>
                    Progettazione Tecnica
                </a>

            </div>
        </div>
    </section>

    <!-- IMMAGINE HERO -->
    <div class="container mb-5">
        <img src="img/Foto_Centinature_Profili/centinatura-hero1.webp" class="img-fluid rounded shadow-sm"
            alt="Profili metallici curvati per una struttura su misura">
    </div>

    <!-- INTRODUZIONE -->
    <section class="py-4">
        <div class="container">
            <h2 class="mb-3">Cos’è la centinatura profili</h2>
            <p class="lead">
                La centinatura è una lavorazione tecnica che permette di
                curvare profili metallici secondo le geometrie richieste.
                TEMA realizza centinature su acciaio, inox e corten per
                profili tubolari, piatti e strutturali; raggi e dimensioni
                vengono definiti in base al progetto.
            </p>
        </div>
    </section>

    <!-- PUNTI DI FORZA -->
    <section class="py-4 bg-light">
        <div class="container">
            <h2 class="mb-4">Punti di forza</h2>
            <ul class="list-group list-group-flush fs-5">
                <li class="list-group-item">✔ Raggi di curvatura definiti in
                    base al progetto</li>
                <li class="list-group-item">✔ Raggi personalizzati in base
                    al progetto</li>
                <li class="list-group-item">✔ Centinatura di profili
                    tubolari, piatti e strutturali</li>
                <li class="list-group-item">✔ Lavorazioni su acciaio, inox e
                    corten</li>
                <li class="list-group-item">✔ Lavorazioni per infissi,
                    pergolati, archi e strutture</li>
            </ul>
        </div>
    </section>

    <!-- GALLERIA -->
    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">Le nostre competenze</h2>

                <p class="lead mb-4">Tecnologia e attenzione ai dettagli per trasformare ogni progetto in una struttura solida e precisa.</p>

            <div class="row g-4">
                <div class="col-md-4">
                    
                    <img src="img/Foto_Centinature_Profili/centinatura1.webp"
                        class="img-fluid rounded shadow-sm lavori-img"
                        alt="Profili metallici con diverse sezioni, alcuni curvati"
                        loading="lazy" decoding="async">
                        
                        
                    <div class="work-info-box mt-3">

                        <div class="work-header">
                            <div class="work-icon">
                                <img src="img/icona-profilo-curvato.svg" alt="">
                            </div>

                            <h3 class="work-title">PROFILI CURVATI</h3>
                        </div>

                        <p class="work-desc">
                            Lavorazioni curate per seguire le geometrie e i raggi indicati nel progetto.
                        </p>
                    </div>
                        
                </div> 
                

                <div class="col-md-4">
                    <img src="img/Foto_Centinature_Profili/centinatura2.webp"
                        class="img-fluid rounded shadow-sm lavori-img" alt="Struttura reticolare metallica ad arco"
                        loading="lazy" decoding="async">
                        <div class="work-info-box mt-3">

                        <div class="work-header">
                            <div class="work-icon">
                                <img src="img/icona-arco.svg" alt="">
                            </div>

                            <h3 class="work-title">STRUTTURE SU MISURA</h3>
                        </div>

                        <p class="work-desc">
                            Realizzazione di strutture metalliche personalizzate
                            per ogni esigenza progettuale.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <img src="img/Foto_Centinature_Profili/centinatura3.webp"
                        class="img-fluid rounded shadow-sm lavori-img" alt="Lavorazione laser su profilo metallico con scintille"
                        loading="lazy" decoding="async">
                    <div class="work-info-box mt-3">

                        <div class="work-header">
                            <div class="work-icon">
                                <i class="bi bi-bullseye" aria-hidden="true"></i>
                            </div>

                            <h3 class="work-title">LAVORAZIONI DI PRECISIONE</h3>
                        </div>

                        <p class="work-desc">
                            Lavorazioni di profili e lamiere secondo le geometrie del progetto.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-final text-center text-white py-5 bg-dark">
        <div class="container">
            <h2 class="fw-bold">Hai bisogno di profili curvati su
                misura?</h2>
            <p class="lead">Contattaci per una centinatura professionale e
                precisa.</p>
            <a href="contatti.php" class="btn btn-light btn-lg">Contattaci</a>
        </div>
    </section>

<?php include 'partials/footer.php'; ?>