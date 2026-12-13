<?php 
$page_title = "Progettazione Tecnica e CAD | TEMA";
$page_description = "Progettazione tecnica con disegni CAD, modelli 3D e scansioni laser per strutture metalliche, infissi e arredi su misura.";
include 'partials/header.php';?>

        <!-- HERO -->
        <header class="py-5 mt-4">
            <div class="container text-center">
                <h1 class="fw-bold text-uppercase">Progettazione Tecnica</h1>
                <p class="lead">Soluzioni tecniche precise, progettate su misura
                    per ogni esigenza.</p>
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

                    <a href="materiali-speciali.php" class="service-link">
                        <i class="bi bi-layers-half me-2"></i> Materiali
                        Speciali
                    </a>

                    <a href="design-arredo.php" class="service-link">
                        <i class="bi bi-brush me-2"></i> Design & Arredo
                    </a>

                    <a href="progettazione-tecnica.php"
                        class="service-link active-service">
                        <i class="bi bi-gear-wide-connected me-2"></i>
                        Progettazione Tecnica
                    </a>

                </div>
            </div>
        </section>

        <!-- IMMAGINE HERO -->
        <div class="container mb-5">
            <img
                src="img/Foto_Progettazione_Tecnica/progettazione-tecnica-hero.webp"
                class="img-fluid rounded shadow-sm" alt="Progettazione Tecnica">
        </div>

        <!-- DESCRIZIONE TECNICA -->
        <section class="py-4">
            <div class="container">
                <h2 class="mb-3">Descrizione tecnica</h2>
                <p class="lead">
                    La progettazione tecnica è il cuore di ogni lavorazione
                    professionale. Attraverso disegni CAD,
                    modelli 3D e analisi strutturali, realizziamo soluzioni
                    precise e affidabili, pronte per essere
                    trasformate in manufatti di alta qualità.
                    <!--(FACCIAMO ANCHE
                    MISURAZIONI E SCANSIONI LASER) -
                    https://www.google.com/search?sca_esv=894fd3fe8c2eef40&rlz=1CDGOYI_enIT959IT959&hl=it&sxsrf=APpeQntvYGzNpntHi2_qXLRODc2rztvpzw%3A1784661208023&udm=7&fbs=ABfTbFVDw6J1-MKhgvYpD2fHgkjD45sh5hnsUGlUktHfwTZr3KYKitCOss7PHsgx-MVkHPeq_rIkBHc70vLfxtj44ZNRbpSSnR5stTidw5VwI3TpjwUdEqTlU5rfp8q_UlW9a7Rk_y7jAOnOR4C15GBCksJ1n9lialWudrMqFJVnAcansFN87mnOaHOIXiiBCmB2nUeffyo5iBsJHzgAa7sVQMfywXZ4kA&q=leica%203d%20disto&sa=X&ved=2ahUKEwjDw-SKveSVAxUTXEEAHSkPHxEQtKgLegQIERAB#fpstate=ive&vld=cid:3ebcddc1,vid:kg0Dm5ZZAnM,st:0-->
                </p>
            </div>
        </section>
       
        <!-- VIDEO SCANSIONE LASER -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-4">Scansione Laser 3D</h2>
        <p class="mb-4 lead">
            Utilizziamo strumenti professionali per effettuare misurazioni e scansioni laser 3D ad alta precisione,
            ideali per progettazioni tecniche complesse e rilievi strutturali.
        </p>

        <div class="ratio ratio-16x9 shadow-sm rounded overflow-hidden" style="max-width: 700px; margin: 0 auto;">
            <iframe 
                src="https://www.youtube.com/embed/kg0Dm5ZZAnM"
                title="Leica 3D Disto - Quick Start"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</section>


        <!-- COSA PROGETTIAMO -->
        <section class="py-4 bg-light">
            <div class="container">
                <h2 class="mb-4">Cosa progettiamo</h2>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-4 border rounded shadow-sm h-100">
                            <h3 class="h5 text-uppercase">Strutture Metalliche</h3>
                            <p>Progetti tecnici per strutture leggere e pesanti,
                                con tavole e dettagli costruttivi.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-4 border rounded shadow-sm h-100">
                            <h3 class="h5 text-uppercase">Infissi</h3>
                            <p>Disegni precisi per infissi su misura, con
                                dettagli tecnici e sezioni.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-4 border rounded shadow-sm h-100">
                            <h3 class="h5 text-uppercase">Arredi e Complementi</h3>
                            <p>Progetti di design per arredi moderni,
                                combinazioni di materiali e finiture.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- GALLERIA -->
        <section class="py-5">
            <div class="container">
                <h2 class="mb-4">Lavori realizzati</h2>

                <div class="row g-4">
                    <div class="col-md-6">
                        <img src="img/Foto_Progettazione_Tecnica/progetto1.webp"
                            class="img-fluid rounded shadow-sm lavori-img"
                            alt="Disegno CAD di un componente industriale con viste in sezione e quote"
                            loading="lazy" decoding="async">
                    </div>
                    <div class="col-md-6">
                        <img src="img/Foto_Progettazione_Tecnica/progetto2.webp"
                            class="img-fluid rounded shadow-sm lavori-img"
                            alt="Tavola tecnica quotata di un cancello metallico a due ante"
                            loading="lazy" decoding="async">
                    </div>
                </div>
            </div>
        </section>

        <!-- VANTAGGI -->
        <section class="py-5 bg-light">
            <div class="container">
                <h2 class="mb-4">Perché scegliere TEMA</h2>

                <ul class="list-group list-group-flush fs-5">
                    <li class="list-group-item">✔ Progetti tecnici precisi</li>
                    <li class="list-group-item">✔ Disegni CAD e modelli 3D</li>
                    <li class="list-group-item">✔ Analisi strutturali</li>
                    <li class="list-group-item">✔ Soluzioni su misura</li>
                    <li class="list-group-item">✔ Tavole tecniche e dettagli costruttivi</li>
                </ul>
            </div>
        </section>

        <!-- CTA -->
        <section class="cta-final text-center text-white py-5">
            <div class="container">
                <h2 class="fw-bold">Hai bisogno di un progetto tecnico?</h2>
                <p class="lead">Realizziamo disegni, modelli e soluzioni su
                    misura per ogni esigenza.</p>
                <a href="contatti.php"
                    class="btn btn-light btn-lg">Contattaci</a>
            </div>
        </section>

        <?php include 'partials/footer.php'; ?>
