<?php
$seo_current_page = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$seo_canonical_paths = [
    'index.php' => '/',
    'portfolio.php' => '/portfolio.php',
    'contatti.php' => '/contatti.php',
    'infissi.php' => '/infissi.php',
    'centinatura-profili.php' => '/centinatura-profili.php',
    'materiali-speciali.php' => '/materiali-speciali.php',
    'design-arredo.php' => '/design-arredo.php',
    'progettazione-tecnica.php' => '/progettazione-tecnica.php',
    'privacy-policy.php' => '/privacy-policy.php',
    'cookie-policy.php' => '/cookie-policy.php',
];
$seo_canonical_url = isset($seo_canonical_paths[$seo_current_page])
    ? 'https://www.temaita.it' . $seo_canonical_paths[$seo_current_page]
    : null;
$seo_share_image = 'https://www.temaita.it/img/job1.webp';
?>
<!DOCTYPE html>
<html lang="it">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($page_title ?? 'TEMA', ENT_QUOTES, 'UTF-8') ?></title>
        <?php if (!empty($page_description)): ?>
            <meta name="description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <?php if ($seo_canonical_url !== null): ?>
            <link rel="canonical" href="<?= htmlspecialchars($seo_canonical_url, ENT_QUOTES, 'UTF-8') ?>">
            <meta property="og:url" content="<?= htmlspecialchars($seo_canonical_url, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="TEMA">
        <meta property="og:locale" content="it_IT">
        <meta property="og:title" content="<?= htmlspecialchars($page_title ?? 'TEMA', ENT_QUOTES, 'UTF-8') ?>">
        <?php if (!empty($page_description)): ?>
            <meta property="og:description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
            <meta name="twitter:description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <meta property="og:image" content="<?= htmlspecialchars($seo_share_image, ENT_QUOTES, 'UTF-8') ?>">
        <meta property="og:image:alt" content="Lavorazioni metalliche e infissi presentati da TEMA">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="<?= htmlspecialchars($page_title ?? 'TEMA', ENT_QUOTES, 'UTF-8') ?>">

        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet">
        <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        <link rel="stylesheet" href="css/style.css?v=2">

        <link rel="icon" type="image/png" href="img/favicon.png">
        <link rel="shortcut icon" href="img/favicon.ico">
        <?php if ($seo_current_page === 'index.php'): ?>
            <?php
            $local_business_schema = [
                '@context' => 'https://schema.org',
                '@type' => 'LocalBusiness',
                '@id' => 'https://www.temaita.it/#business',
                'name' => 'TEMA',
                'url' => 'https://www.temaita.it/',
                'logo' => 'https://www.temaita.it/img/logo-navbar.png',
                'description' => $page_description ?? '',
                'telephone' => '+393393904686',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Zona Artigianale s/n',
                    'postalCode' => '72020',
                    'addressLocality' => 'Erchie',
                    'addressRegion' => 'Puglia',
                    'addressCountry' => 'IT',
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => 40.44146164622525,
                    'longitude' => 17.72125121354723,
                ],
                'hasMap' => 'https://www.google.com/maps?q=40.44146164622525%2C17.72125121354723',
            ];
            ?>
            <script type="application/ld+json"><?= json_encode(
                $local_business_schema,
                JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            ) ?></script>
        <?php endif; ?>
    </head>

    <body>

        <a class="skip-link" href="#main-content">Vai al contenuto principale</a>

        <!-- NAVBAR -->
        <nav
            class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm"
            aria-label="Navigazione principale">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center"
                    href="index.php">
                    <img src="img/logo-navbar.png" alt="Logo TEMA"
                        class="logo-navbar">
                </a>

                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false"
                    aria-label="Apri il menu principale">
                    <span class="navbar-toggler-icon" aria-hidden="true"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link"
                                href="index.php#servizi">Servizi</a></li>
                        <li class="nav-item"><a class="nav-link"
                                href="portfolio.php">Portfolio</a></li>
                        <li class="nav-item"><a class="nav-link"
                                href="contatti.php">Contatti</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <main id="main-content" tabindex="-1">