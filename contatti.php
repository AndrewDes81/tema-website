<?php
$formValues = [
    'nome' => '',
    'email' => '',
    'telefono' => '',
    'messaggio' => '',
];
$formStatus = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formValues as $field => $value) {
        $postedValue = $_POST[$field] ?? '';
        $formValues[$field] = is_string($postedValue) ? trim($postedValue) : '';
    }

    $nome = $formValues['nome'];
    $email = $formValues['email'];
    $telefono = $formValues['telefono'];
    $messaggio = $formValues['messaggio'];
    $telefonoCifre = preg_replace('/\D+/', '', $telefono);

    if (
        preg_match('/^.{2,100}$/us', $nome) !== 1 ||
        strlen($email) > 254 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        preg_match('/^\+?[0-9\s().-]{6,29}$/', $telefono) !== 1 ||
        strlen($telefonoCifre) < 7 ||
        strlen($telefonoCifre) > 15 ||
        preg_match('/^.{10,3000}$/us', $messaggio) !== 1
    ) {
        $formStatus = 'invalid';
    } else {
        $corpo = "Nuova richiesta dal modulo contatti TEMA\n\n"
            . "Nome: {$nome}\n"
            . "Email: {$email}\n"
            . "Telefono: {$telefono}\n\n"
            . "Messaggio:\n{$messaggio}\n";
        $headers = "From: TEMA <no-reply@temaita.it>\r\n"
            . "Reply-To: {$email}\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: 8bit";

        if (mail('infotema.ap@gmail.com', 'Nuovo messaggio dal sito TEMA', $corpo, $headers)) {
            $formStatus = 'success';
            $formValues = array_fill_keys(array_keys($formValues), '');
        } else {
            error_log('Invio modulo contatti fallito tramite mail().');
            $formStatus = 'error';
        }
    }
}

$escape = static function ($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

$page_title = "Contatti | TEMA";
$page_description = "Contatta TEMA per informazioni, consulenze e preventivi su infissi, arredi e lavorazioni metalliche su misura.";
include 'partials/header.php'; ?>

        <!-- HERO -->
        <header class="py-5 mt-4 text-center">
            <div class="container">
                <h1 class="fw-bold text-uppercase">Contatti</h1>
                <p class="lead text-muted">Siamo a tua disposizione per
                    consulenze, preventivi e informazioni tecniche.</p>
            </div>
        </header>

      <!-- SEZIONE CONTATTI PREMIUM -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 gy-5">

            <!-- COLONNA SINISTRA: BOX CONTATTI PREMIUM -->
            <div class="col-lg-4">
                <div class="contact-box-thin p-4">
                    <h2>TEMA</h2>
                    <p class="text-muted mb-3">P.I. 03456540735</p>

                    <!-- INDIRIZZO -->
                    <div class="contact-line mb-4 d-flex align-items-start">
                        <i class="bi bi-geo-alt contact-icon-thin me-3" aria-hidden="true"></i>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Sede</h3>
                            <p class="text-muted mb-0">Zona Artigianale,</p>
                            <p class="text-muted mb-0">72020 - Erchie (BRINDISI)</p>
                            <p class="text-muted mb-0">Italia</p>
                        </div>
                    </div>

                    <!-- TELEFONO -->
                    <div class="contact-line mb-4 d-flex align-items-start">
                        <i class="bi bi-telephone contact-icon-thin me-3" aria-hidden="true"></i>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Telefono</h3>
                            <p class="text-muted mb-0"><a class="contact-detail-link" href="tel:+393393904686">+39 339 3904686</a></p>
                        </div>
                    </div>

                    <!-- EMAIL -->
                    <div class="contact-line mb-4 d-flex align-items-start">
                        <i class="bi bi-envelope contact-icon-thin me-3" aria-hidden="true"></i>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Email</h3>
                            <p class="text-muted mb-0"><a class="contact-detail-link" href="mailto:infotema.ap@gmail.com">infotema.ap@gmail.com</a></p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- COLONNA DESTRA: FORM PREMIUM -->
            <div class="col-lg-8">
                <div class="contact-box p-4 rounded border-0 shadow-sm">
                    <h3 class="fw-bold mb-3">Richiedi informazioni</h3>
                    <p class="text-muted mb-4">Compila il form per ricevere assistenza tecnica o commerciale.</p>

                    <form id="contattiForm" method="post" action="contatti.php" novalidate>

                        <div class="mb-3">
                            <label class="form-label" for="nome">Nome e Cognome *</label>
                            <input type="text" class="form-control elegant-input" id="nome" name="nome" value="<?= $escape($formValues['nome']) ?>" autocomplete="name" minlength="2" maxlength="100" aria-describedby="nomeFeedback" required>
                            <div class="invalid-feedback" id="nomeFeedback">Inserisci nome e cognome (almeno 2 caratteri).</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="email">Email *</label>
                            <input type="email" class="form-control elegant-input" id="email" name="email" value="<?= $escape($formValues['email']) ?>" autocomplete="email" maxlength="254" aria-describedby="emailFeedback" required>
                            <div class="invalid-feedback" id="emailFeedback">Inserisci un indirizzo email valido.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="telefono">Telefono *</label>
                            <input type="tel" class="form-control elegant-input" id="telefono" name="telefono" value="<?= $escape($formValues['telefono']) ?>" autocomplete="tel" inputmode="tel" maxlength="30" placeholder="Es. +39 339 3904686" aria-describedby="telefonoFeedback" required>
                            <div class="invalid-feedback" id="telefonoFeedback">Inserisci un numero valido di 7-15 cifre. Puoi usare +, spazi, parentesi e trattini.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="messaggio">Messaggio *</label>
                            <textarea class="form-control elegant-input" id="messaggio" name="messaggio" rows="4" minlength="10" maxlength="3000" aria-describedby="messaggioFeedback" required><?= $escape($formValues['messaggio']) ?></textarea>
                            <div class="invalid-feedback" id="messaggioFeedback">Il messaggio deve contenere da 10 a 3000 caratteri.</div>
                        </div>

                        <p class="small text-muted mb-3">
                            Useremo i dati inseriti per rispondere alla tua richiesta.
                            Consulta la <a href="privacy-policy.php">Privacy Policy</a>.
                        </p>

                        <button type="submit" class="btn btn-dark px-4 py-2 rounded-3">
                            <i class="bi bi-send me-2" aria-hidden="true"></i> Invia richiesta
                        </button>

                    </form>

                    <?php if ($formStatus === 'success'): ?>
                        <div class="alert-success-tema mt-4" role="status">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Messaggio inviato correttamente! Ti risponderemo entro 24 ore.
                        </div>
                    <?php elseif ($formStatus === 'invalid'): ?>
                        <div class="alert alert-danger mt-4" role="alert">
                            Controlla i dati inseriti: verifica email e telefono e scrivi un messaggio di almeno 10 caratteri.
                        </div>
                    <?php elseif ($formStatus === 'error'): ?>
                        <div class="alert alert-danger mt-4" role="alert">
                            Non è stato possibile inviare il messaggio. Riprova più tardi o contattaci via email.
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>

        <!-- MAPPA SOTTO -->
        <div class="mt-5">
            <h3 class="fw-bold mb-3">Dove siamo</h3>

            <div class="map-box ratio ratio-16x9">
                <iframe
                    src="https://www.google.com/maps?q=40.44146164622525%2C17.72125121354723&z=17&output=embed"
                    title="Mappa della sede TEMA a Erchie"
                    style="border:0;" allowfullscreen loading="lazy"></iframe>
            </div>
            <div class="d-flex flex-column flex-sm-row gap-2 mt-3">
                <a class="btn btn-primary" target="_blank" rel="noopener noreferrer"
                    href="https://www.google.com/maps/dir/?api=1&destination=40.44146164622525%2C17.72125121354723">
                    <i class="bi bi-signpost-2 me-2" aria-hidden="true"></i>Indicazioni stradali
                </a>
                <a class="btn btn-outline-dark" target="_blank" rel="noopener noreferrer"
                    href="https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=40.44146164622525%2C17.72125121354723">
                    <i class="bi bi-person-walking me-2" aria-hidden="true"></i>Vedi Street View
                </a>
            </div>
        </div>

    </div>
</section>

<?php include 'partials/footer.php'; ?>
