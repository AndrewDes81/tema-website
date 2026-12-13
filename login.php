<?php
session_start();

if (isset($_SESSION['logged']) && $_SESSION['logged'] === true) {
    header('Location: admin/admin.php');
    exit;
}

$configured_admin_user = getenv('TEMA_ADMIN_USER');
$configured_admin_password_hash = getenv('TEMA_ADMIN_PASSWORD_HASH');

if (
    (!is_string($configured_admin_user) || $configured_admin_user === '')
    || (!is_string($configured_admin_password_hash) || $configured_admin_password_hash === '')
) {
    $document_root = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', DIRECTORY_SEPARATOR);
    if ($document_root !== '') {
        $private_config_paths = [
            dirname($document_root) . DIRECTORY_SEPARATOR . 'tema-website-admin-auth.php',
            dirname($document_root) . DIRECTORY_SEPARATOR . '.tema-admin-auth.php',
        ];
        foreach ($private_config_paths as $private_config_path) {
            if (is_file($private_config_path) && is_readable($private_config_path)) {
                $private_config = require $private_config_path;
                if (is_array($private_config)) {
                    if (!is_string($configured_admin_user) || $configured_admin_user === '') {
                        $configured_admin_user = $private_config['username'] ?? null;
                    }
                    if (!is_string($configured_admin_password_hash) || $configured_admin_password_hash === '') {
                        $configured_admin_password_hash = $private_config['password_hash'] ?? null;
                    }
                }
            }
            if (
                is_string($configured_admin_user)
                && $configured_admin_user !== ''
                && is_string($configured_admin_password_hash)
                && $configured_admin_password_hash !== ''
            ) {
                break;
            }
        }
    }
}

if (
    (!is_string($configured_admin_user) || $configured_admin_user === '')
    || (!is_string($configured_admin_password_hash) || $configured_admin_password_hash === '')
) {
    $private_config_path = __DIR__ . DIRECTORY_SEPARATOR . '.tema-admin-auth.php';
    if (is_file($private_config_path) && is_readable($private_config_path)) {
        $private_config = require $private_config_path;
        if (is_array($private_config)) {
            if (!is_string($configured_admin_user) || $configured_admin_user === '') {
                $configured_admin_user = $private_config['username'] ?? null;
            }
            if (!is_string($configured_admin_password_hash) || $configured_admin_password_hash === '') {
                $configured_admin_password_hash = $private_config['password_hash'] ?? null;
            }
        }
    }
}

$login_configuration_error = !is_string($configured_admin_user)
    || $configured_admin_user === ''
    || !is_string($configured_admin_password_hash)
    || $configured_admin_password_hash === '';
if ($login_configuration_error) {
    http_response_code(503);
}
$error = $login_configuration_error
    ? 'Accesso non disponibile: la configurazione di autenticazione del server è incompleta.'
    : '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !$login_configuration_error) {
    $username = $_POST['username'] ?? null;
    $password = $_POST['password'] ?? null;

    if (
        is_string($username)
        && is_string($password)
        && hash_equals($configured_admin_user, $username)
        && password_verify($password, $configured_admin_password_hash)
    ) {
        session_regenerate_id(true);
        $_SESSION['logged'] = true;
        header('Location: admin/admin.php');
        exit;
    }

    $error = 'Credenziali non valide.';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Area Riservata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>

<body>
<div class="login-wrapper">
    <div class="login-card">
        <h2 class="login-title">Area Riservata</h2>

        <?php if ($error !== ''): ?>
            <div class="login-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if (!$login_configuration_error): ?>
            <form method="post" action="login.php">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control login-input" autocomplete="username" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-field">
                        <input type="password" id="password" name="password" class="form-control login-input" autocomplete="current-password" required>
                        <button type="button" class="password-toggle" data-password-toggle aria-label="Mostra password" aria-controls="password" aria-pressed="false">
                            <svg class="password-icon password-icon-eye" data-password-icon="show" aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                                <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"></path>
                                <circle cx="12" cy="12" r="2.5"></circle>
                            </svg>
                            <svg class="password-icon password-icon-eye-off" data-password-icon="hide" aria-hidden="true" focusable="false" viewBox="0 0 24 24" hidden>
                                <path d="m3 3 18 18"></path>
                                <path d="M10.6 6.2A10.7 10.7 0 0 1 12 6c6 0 9.5 6 9.5 6a17.5 17.5 0 0 1-3.1 3.8M6.2 6.8C3.9 8.3 2.5 12 2.5 12s3.5 6 9.5 6a9.9 9.9 0 0 0 3.1-.5"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-btn w-100">Accedi</button>
            </form>
        <?php endif; ?>
    </div>
</div>
<script src="js/login.js"></script>
</body>
</html>
