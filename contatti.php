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

    if (
        preg_match('/^.{2,}$/us', $nome) !== 1 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[0-9]{7,15}$/', $telefono) ||
        preg_match('/^.{10,}$/us', $messaggio) !== 1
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

$page_title = "Contatti – TEMA";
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
        <div class="row g-5">

            <!-- COLONNA SINISTRA: BOX CONTATTI PREMIUM -->
            <div class="col-lg-4">
                <div class="contact-box-thin p-4">
                    <h2>TEMA</h2>
                    <p class="text-muted mb-3">P.I. 01234567890</p>

                    <!-- INDIRIZZO -->
                    <div class="contact-line mb-4 d-flex align-items-start">
                        <i class="bi bi-geo-alt contact-icon-thin me-3"></i>
                        <div>
                            <h5 class="fw-bold mb-1">Sede</h5>
                            <p class="text-muted mb-0">Zona Artigianale,</p>
                            <p class="text-muted mb-0">72020 - Erchie (BRINDISI)</p>
                            <p class="text-muted mb-0">Italia</p>
                        </div>
                    </div>

                    <!-- TELEFONO -->
                    <div class="contact-line mb-4 d-flex align-items-start">
                        <i class="bi bi-telephone contact-icon-thin me-3"></i>
                        <div>
                            <h5 class="fw-bold mb-1">Telefono</h5>
                            <p class="text-muted mb-0">+39 339 3904686</p>
                        </div>
                    </div>

                    <!-- EMAIL -->
                    <div class="contact-line mb-4 d-flex align-items-start">
                        <i class="bi bi-envelope contact-icon-thin me-3"></i>
                        <div>
                            <h5 class="fw-bold mb-1">Email</h5>
                            <p class="text-muted mb-0">infotema.ap@gmail.com</p>
                        </div>
                    </div>

                    <!-- SOCIAL -->
                    <div class="mt-4">
                        <a href="#" class="social-icon-thin me-3"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-icon-thin"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-icon-thin ms-3"><i class="bi bi-linkedin"></i></a>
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
                            <label class="form-label">Nome e Cognome *</label>
                            <input type="text" class="form-control elegant-input" id="nome" name="nome" value="<?= $escape($formValues['nome']) ?>" required>
                            <div class="invalid-feedback">Inserisci il tuo nome.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control elegant-input" id="email" name="email" value="<?= $escape($formValues['email']) ?>" required>
                            <div class="invalid-feedback">Inserisci una email valida.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Telefono *</label>
                            <input type="tel" class="form-control elegant-input" id="telefono" name="telefono" value="<?= $escape($formValues['telefono']) ?>" required>
                            <div class="invalid-feedback">Inserisci un numero di telefono valido.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Messaggio *</label>
                            <textarea class="form-control elegant-input" id="messaggio" name="messaggio" rows="4" required><?= $escape($formValues['messaggio']) ?></textarea>
                            <div class="invalid-feedback">Il messaggio deve contenere almeno 10 caratteri.</div>
                        </div>

                        <button type="submit" class="btn btn-dark px-4 py-2 rounded-3">
                            <i class="bi bi-send me-2"></i> Invia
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

            <!-- VERSIONE CORRETTA -->
            <div class="map-box ratio ratio-16x9">
                <iframe
                    src="https://www.google.com/maps?q=Erchie+Zona+Artigianale&output=embed"
                    style="border:0;" allowfullscreen loading="lazy"></iframe>
            </div>
        </div>

    </div>
</section>

<?php include 'partials/footer.php'; ?>
