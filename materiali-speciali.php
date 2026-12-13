<?php 
$page_title = "Materiali e Finiture Speciali | TEMA";
$page_description = "Scopri le finiture TEMA in acciaio inox, corten e ottone, con campioni e combinazioni per progetti e componenti su misura.";
include 'partials/header.php'; ?>

<!-- HERO -->
<header class="py-5 mt-4">
    <div class="container text-center">
        <h1 class="fw-bold text-uppercase">Materiali Speciali</h1>
        <p class="lead">Acciaio inox, corten e ottone per progetti che
            richiedono resistenza, estetica e carattere.</p>
    </div>
</header>
<section class="py-4 bg-light border-bottom">
    <div class="container">
        <div
            class="d-flex flex-wrap gap-3 justify-content-center service-menu">

            <a href="infissi.php" class="service-link">
                <i class="bi bi-door-closed me-2"></i> Infissi
            </a>

            <a href="centinatura-profili.php" class="service-link">
                <i class="bi bi-bounding-box-circles me-2"></i> Centinatura
                Profili
            </a>

            <a href="materiali-speciali.php"
                class="service-link active-service">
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
    <img src="img/Foto_Materiali_Speciali/materiali-speciali-hero.png"
        class="img-fluid rounded shadow-sm" alt="Campioni e finiture di materiali metallici speciali">
</div>

<!-- DESCRIZIONE TECNICA -->
<section class="py-4">
    <div class="container">
        <h2 class="mb-3">Descrizione tecnica</h2>
        <!-- --------------- Descrizione alternativa e più completa inerente all'imh hero ------------
                Metalli che definiscono lo spazio.
                Acciaio inox brunito, corten e ottone ossidato si incontrano in un linguaggio essenziale e contemporaneo, dando vita a superfici dal forte carattere estetico. Materiali autentici, lavorati con precisione artigianale, per trasformare ogni ambiente in uno spazio unico, elegante e senza tempo. -->
        <p class="lead">
            I materiali speciali come acciaio inox, corten e ottone
            permettono di realizzare strutture e componenti
            che uniscono resistenza, estetica e durabilità. Ideali per
            ambienti esterni, progetti di design
            contemporaneo e soluzioni che richiedono un forte impatto
            visivo.
        </p>
    </div>
</section>

<!-- MATERIALI + TAVOLOZZE -->
<section class="py-4 bg-light">
    <div class="container">
        <h2 class="mb-4">Materiali disponibili</h2>

        <div class="row g-4">

            <!-- ACCIAIO INOX -->
            <div class="col-md-4">
                <div
                    class="p-4 border rounded shadow-sm h-100 material-box position-relative">

                    <!-- Pulsante More/Occhio -->
                    <button
                        type="button"
                        class="btn btn-light btn-sm position-absolute top-0 end-0 me-2 mt-2"
                        data-bs-toggle="modal"
                        data-bs-target="#modalInox"
                        aria-label="Visualizza le finiture dell'acciaio inox">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>

                    <h3 class="h5 text-uppercase">Acciaio Inox</h3>
                    <p>Finitura Satinato, Lucido e
                        Brunito.<br>Resistente alla corrosione, ideale
                        per ambienti esterni e design moderni.</p>

                    <div class="material-swatches mt-3">
                        <div class="swatch-item text-center">
                            <button type="button" class="swatch-preview">
                                <img src="img/Foto_Materiali_Speciali/acciaio/inox-satinato.webp"
                                    alt="Campione di acciaio inox satinato" loading="lazy">
                            </button>
                            <span class="swatch-label">Satinato</span>
                        </div>

                        <div class="swatch-item text-center">
                            <button type="button" class="swatch-preview">
                                <img src="img/Foto_Materiali_Speciali/acciaio/inox-lucido.webp"
                                    alt="Campione di acciaio inox lucido" loading="lazy">
                            </button>
                            <span class="swatch-label">Lucido</span>
                        </div>

                        <div class="swatch-item text-center">
                            <button type="button" class="swatch-preview">
                                <img src="img/Foto_Materiali_Speciali/acciaio/inox-brunito.webp"
                                    alt="Campione di acciaio inox brunito" loading="lazy">
                            </button>
                            <span class="swatch-label">Brunito</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ACCIAIO CORTEN -->
            <div class="col-md-4">
                <div
                    class="p-4 border rounded shadow-sm h-100 material-box position-relative">

                    <!-- Pulsante More/Occhio -->
                    <button
                        type="button"
                        class="btn btn-light btn-sm position-absolute top-0 end-0 me-2 mt-2"
                        data-bs-toggle="modal"
                        data-bs-target="#modalCorten"
                        aria-label="Visualizza le finiture dell'acciaio corten">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>

                    <h3 class="h5 text-uppercase">Acciaio Corten</h3>
                    <p>Materiale vivo, con ossidazione controllata che
                        dona carattere e unicità.</p>

                    <div class="material-swatches mt-3">
                        <div class="swatch-item text-center">
                            <button type="button" class="swatch-preview">
                                <img src="img/Foto_Materiali_Speciali/corten/corten1.jpg"
                                    alt="Campione di acciaio corten brunito" loading="lazy">
                            </button>
                            <span class="swatch-label">Brunito</span>
                        </div>

                        <div class="swatch-item text-center">
                            <button type="button" class="swatch-preview">
                                <img src="img/Foto_Materiali_Speciali/corten/corten2.webp"
                                    alt="Campione di acciaio corten con ossidazione media" loading="lazy">
                            </button>
                            <span class="swatch-label">Medio</span>
                        </div>

                        <div class="swatch-item text-center">
                            <button type="button" class="swatch-preview">
                                <img src="img/Foto_Materiali_Speciali/corten/corten3.webp"
                                    alt="Campione di acciaio corten con patina ossidata" loading="lazy">
                            </button>
                            <span class="swatch-label">Patina ossidata</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- OTTONE -->
            <div class="col-md-4">
                <div
                    class="p-4 border rounded shadow-sm h-100 material-box position-relative">

                    <!-- Pulsante More/Occhio -->
                    <button
                        type="button"
                        class="btn btn-light btn-sm position-absolute top-0 end-0 me-2 mt-2"
                        data-bs-toggle="modal"
                        data-bs-target="#modalOttone"
                        aria-label="Visualizza le finiture dell'ottone">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>

                    <h3 class="h5 text-uppercase">Ottone</h3>
                    <p>Finitura Satinato, Lucido e Brunito.<br>Leghe e
                        finiture particolari per progetti esclusivi e
                        personalizzati.</p>

                    <div class="material-swatches mt-3">
                        <div class="swatch-item text-center">
                            <button type="button" class="swatch-preview">
                                <img src="img/Foto_Materiali_Speciali/ottone/ottone1.webp"
                                    alt="Campione di ottone satinato" loading="lazy">
                            </button>
                            <span class="swatch-label">Satinato</span>
                        </div>

                        <div class="swatch-item text-center">
                            <button type="button" class="swatch-preview">
                                <img src="img/Foto_Materiali_Speciali/ottone/ottone2.jpg"
                                    alt="Campione di ottone con finitura ossidata" loading="lazy">
                            </button>
                            <span class="swatch-label">Ossidato</span>
                        </div>

                        <div class="swatch-item text-center">
                            <button type="button" class="swatch-preview">
                                <img src="img/Foto_Materiali_Speciali/ottone/ottone-brunito-delabre.webp"
                                    alt="Campione di ottone brunito" loading="lazy">
                            </button>
                            <span class="swatch-label">Brunito</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- VANTAGGI -->
        <section class="py-5 bg-light">
            <div class="container">
                <h2 class="mb-4">Perché scegliere TEMA</h2>

                <ul class="list-group list-group-flush fs-5">
                    <li class="list-group-item">✔ Campioni e finiture consultabili</li>
                    <li class="list-group-item">✔ Resistenza agli agenti
                        atmosferici</li>
                    <li class="list-group-item">✔ Finiture di alto
                        livello</li>
                    <li class="list-group-item">✔ Progetti
                        personalizzati</li>
                    <li class="list-group-item">✔ Lavorazioni
                        artigianali</li>
                </ul>
            </div>
        </section>

        <!-- CTA -->
        <section class="cta-final text-center text-white py-5">
            <div class="container">
                <h2 class="fw-bold">Hai un progetto in mente?</h2>
                <p class="lead">Realizziamo lavorazioni in inox, corten
                    e ottone
                    su misura.</p>
                <a href="contatti.php"
                    class="btn btn-light btn-lg">Contattaci</a>
            </div>
        </section>

        <!-- MODAL IMMAGINE -->
        <div id="materialSampleModal" class="img-modal" role="dialog" aria-modal="true"
            aria-label="Anteprima campione di materiale" aria-hidden="true" tabindex="-1">
            <button type="button" class="img-modal-close" aria-label="Chiudi anteprima">&times;</button>
            <img id="imgModalContent" alt="">
        </div>

        <!-- Modal Acciaio Inox -->
        <div class="modal fade" id="modalInox" tabindex="-1" aria-hidden="true" aria-labelledby="modalInoxTitle">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalInoxTitle">Tavolozze Acciaio
                            Inox</h5>
                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Chiudi"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-4">
                                <div class="modal-swatch-box">
                                    <img
                                        src="img/Foto_Materiali_Speciali/modal_inox/acciaio-brunito2.webp"
                                        class="modal-swatch" alt="" loading="lazy">
                                </div>
                                <p class="text-center mt-1">Acciaio
                                    Brunito</p>
                            </div>

                            <div class="col-4">
                                <div class="modal-swatch-box">
                                    <img
                                        src="img/Foto_Materiali_Speciali/modal_inox/acciaio-brunito3.webp"
                                        class="modal-swatch" alt="" loading="lazy">
                                </div>
                                <p class="text-center mt-1">Acciaio
                                    Brunito</p>
                            </div>

                            <div class="col-4">
                                <div class="modal-swatch-box">
                                    <img
                                        src="img/Foto_Materiali_Speciali/modal_inox/acciaio-brunito4.webp"
                                        class="modal-swatch" alt="" loading="lazy">
                                </div>
                                <p class="text-center mt-1">Tipi
                                    Acciaio</p>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Modal Acciaio Corten -->
        <div class="modal fade" id="modalCorten" tabindex="-1" aria-hidden="true" aria-labelledby="modalCortenTitle">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalCortenTitle">Tavolozze Acciaio
                            Corten</h5>
                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Chiudi"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-4">
                                <div class="modal-swatch-box">
                                    <img
                                        src="img/Foto_Materiali_Speciali/modal_corten/tavolozzaCorten.webp"
                                        class="modal-swatch" alt="" loading="lazy">
                                </div>
                                <p class="text-center mt-1">Ossidazione
                                    Leggera</p>
                            </div>

                            <div class="col-4">
                                <div class="modal-swatch-box">
                                    <img
                                        src="img/Foto_Materiali_Speciali/modal_corten/corten-ossidazione-media.webp"
                                        class="modal-swatch" alt="" loading="lazy">
                                </div>
                                <p class="text-center mt-1">Ossidazione
                                    Media</p>
                            </div>

                            <div class="col-4">
                                <div class="modal-swatch-box">
                                    <img
                                        src="img/Foto_Materiali_Speciali/modal_corten/corten-ossidazione-profonda.webp"
                                        class="modal-swatch" alt="" loading="lazy">
                                </div>
                                <p class="text-center mt-1">Ossidazione
                                    Profonda</p>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Modal Ottone -->
        <div class="modal fade" id="modalOttone" tabindex="-1" aria-hidden="true" aria-labelledby="modalOttoneTitle">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalOttoneTitle">Tavolozze Ottone</h5>
                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Chiudi"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-4">
                                <div class="modal-swatch-box">
                                    <img
                                        src="img/Foto_Materiali_Speciali/modal_ottone/ottone-extra-satinato.webp"
                                        class="modal-swatch" alt="" loading="lazy">
                                </div>
                                <p class="text-center mt-1">Extra
                                    Satinato</p>
                            </div>

                            <div class="col-4">
                                <div class="modal-swatch-box">
                                    <img
                                        src="img/Foto_Materiali_Speciali/modal_ottone/ottone-ossidato.webp"
                                        class="modal-swatch" alt="" loading="lazy">
                                </div>
                                <p class="text-center mt-1">Ossidato</p>
                            </div>

                            <div class="col-4">
                                <div class="modal-swatch-box">
                                    <img
                                        src="img/Foto_Materiali_Speciali/modal_ottone/ottone-brunito-scuro.webp"
                                        class="modal-swatch" alt="" loading="lazy">
                                </div>
                                <p class="text-center mt-1">Brunito
                                    Scuro</p>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
        <?php include 'partials/footer.php'; ?>
