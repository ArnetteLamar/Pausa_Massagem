<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Guarda o utilizador na sessão depois de login.
 */
function login_user(array $user): void
{
    // Forma "nova" (array completo)
    $_SESSION['user'] = [
        'id'    => (int)$user['id'],
        'name'  => $user['NAME'],   // no teu SQL é NAME
        'email' => $user['email'],
        'role'  => $user['role'],
    ];

    // Forma "compatível" (para ficheiros que ainda verificam user_id/role/name)
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['name']    = $user['NAME'];
    $_SESSION['role']    = $user['role'];

    session_regenerate_id(true);
}
/** Faz logout (termina sessão). */
function logout_user(): void
{
    // Limpa variáveis de sessão
    $_SESSION = [];

    // Apaga cookie da sessão (se estiver ativo)
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    // Destroi a sessão
    session_destroy();
}


/** Devolve o utilizador autenticado ou null.*/
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**True/false se há alguém autenticado.*/
function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

/**True/false se o utilizador é admin.*/
function is_admin(): bool
{
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

/**Redireciona para login se não estiver autenticado.*/
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/** Redireciona para login ou erro se não for admin.*/
function require_admin(): void
{
    if (!is_logged_in() || !is_admin()) {
        header('Location: ../login.php');
        exit;
    }
}
