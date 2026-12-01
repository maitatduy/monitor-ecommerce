<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

const SESSION_NAME = 'monito_session';
const SESSION_IDLE_SECONDS = 7200;
const LOGIN_WINDOW_MINUTES = 15;
const LOGIN_LIMIT_PER_ACCOUNT = 5;
const LOGIN_LIMIT_PER_IP = 20;
const SESSION_EXPIRED_MESSAGE = 'Phiên làm việc đã hết hạn. Vui lòng thử lại.';

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', (string) SESSION_IDLE_SECONDS);
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();

    $is_expired = isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > SESSION_IDLE_SECONDS;

    if ($is_expired) {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    $_SESSION['last_activity'] = time();
}

function auth_key(string $password_hash): string
{
    return hash('sha256', $password_hash);
}

function current_user(): ?array
{
    if (session_status() !== PHP_SESSION_ACTIVE && !isset($_COOKIE[SESSION_NAME])) {
        return null;
    }

    start_session();

    if (!isset($_SESSION['user_id'], $_SESSION['auth_key'])) {
        return null;
    }

    $user = fetch_one('SELECT * FROM users WHERE id = :id', ['id' => $_SESSION['user_id']]);

    if ($user === null || !hash_equals($_SESSION['auth_key'], auth_key($user['password_hash']))) {
        unset($_SESSION['user_id'], $_SESSION['auth_key']);
        return null;
    }

    return $user;
}

function login_user(int $user_id, string $password_hash): void
{
    start_session();
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user_id;
    $_SESSION['auth_key'] = auth_key($password_hash);
    unset($_SESSION['csrf_token']);
}

function logout_user(): void
{
    start_session();
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    setcookie(SESSION_NAME, '', [
        'expires' => time() - 3600,
        'path' => $cookie['path'],
        'secure' => $cookie['secure'],
        'httponly' => $cookie['httponly'],
        'samesite' => $cookie['samesite'],
    ]);
    session_destroy();
}

function csrf_field(): string
{
    start_session();
    $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
}

function is_valid_csrf(): bool
{
    start_session();
    $token = $_POST['csrf_token'] ?? null;

    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function set_flash(string $message): void
{
    start_session();
    $_SESSION['flash'] = $message;
}

function take_flash(): ?string
{
    start_session();
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $message;
}

function remember_page(string $area): void
{
    start_session();
    unset($_SESSION['next_page'][$area]);

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $query = $_SERVER['QUERY_STRING'] ?? '';
        $_SESSION['next_page'][$area] = basename($_SERVER['SCRIPT_NAME']) . ($query === '' ? '' : '?' . $query);
    }
}

function take_next_page(string $area, string $default): string
{
    start_session();
    $page = $_SESSION['next_page'][$area] ?? $default;
    unset($_SESSION['next_page']);

    return $page;
}

function require_login(): array
{
    $user = current_user();

    if ($user === null) {
        remember_page('customer');
        redirect('login.php');
    }

    return $user;
}

function require_admin(): array
{
    $user = current_user();

    if ($user === null) {
        remember_page('admin');
        redirect('login.php');
    }

    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('Bạn không có quyền mở trang này.');
    }

    return $user;
}

function verify_password(string $email, string $password, ?string $password_hash): ?bool
{
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $window = LOGIN_WINDOW_MINUTES;

    run_query('DELETE FROM login_attempts WHERE created_at < NOW() - INTERVAL 1 DAY');
    run_query(
        'INSERT INTO login_attempts (email, ip_address) VALUES (:email, :ip_address)',
        ['email' => $email, 'ip_address' => $ip_address]
    );
    $attempt_id = (int) db()->lastInsertId();

    $attempts = fetch_one(
        "SELECT COUNT(*) AS ip_count, COUNT(CASE WHEN email = :email THEN 1 END) AS account_count
        FROM login_attempts
        WHERE ip_address = :ip_address AND created_at >= NOW() - INTERVAL $window MINUTE",
        ['email' => $email, 'ip_address' => $ip_address]
    );

    if ($attempts['account_count'] > LOGIN_LIMIT_PER_ACCOUNT || $attempts['ip_count'] > LOGIN_LIMIT_PER_IP) {
        run_query('DELETE FROM login_attempts WHERE id = :id', ['id' => $attempt_id]);
        return null;
    }

    if ($password_hash === null || $password_hash === '!') {
        password_hash($password, PASSWORD_DEFAULT);
        return false;
    }

    return password_verify($password, $password_hash);
}

function clear_login_attempts(string $email): void
{
    run_query(
        'DELETE FROM login_attempts WHERE email = :email AND ip_address = :ip_address',
        ['email' => $email, 'ip_address' => $_SERVER['REMOTE_ADDR']]
    );
}

function attempt_login(string $email, string $password, ?string $required_role = null): ?string
{
    $invalid_message = 'Email hoặc mật khẩu không đúng.';

    if (validate_email($email) !== null || $password === '' || strlen($password) > 72) {
        return $invalid_message;
    }

    $user = fetch_one('SELECT * FROM users WHERE email = :email', ['email' => $email]);
    $has_role = $user !== null && ($required_role === null || $user['role'] === $required_role);
    $is_valid = verify_password($email, $password, $user['password_hash'] ?? null);

    if ($is_valid === null) {
        return 'Bạn đã thử quá nhiều lần. Vui lòng chờ ' . LOGIN_WINDOW_MINUTES . ' phút rồi thử lại.';
    }

    if (!$is_valid || !$has_role) {
        return $invalid_message;
    }

    $password_hash = $user['password_hash'];

    if (password_needs_rehash($password_hash, PASSWORD_DEFAULT)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        run_query(
            'UPDATE users SET password_hash = :password_hash WHERE id = :id',
            ['password_hash' => $password_hash, 'id' => $user['id']]
        );
    }

    clear_login_attempts($email);
    login_user($user['id'], $password_hash);

    return null;
}

function validate_email(string $email): ?string
{
    if (strlen($email) > 190 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return 'Email không hợp lệ.';
    }

    return null;
}

function validate_full_name(string $full_name): ?string
{
    if ($full_name === '' || mb_strlen($full_name) > 100) {
        return 'Họ và tên phải có từ 1 đến 100 ký tự.';
    }

    return null;
}

function validate_new_password(string $password): ?string
{
    if (mb_strlen($password) < 8) {
        return 'Mật khẩu phải có ít nhất 8 ký tự.';
    }

    if (strlen($password) > 72) {
        return 'Mật khẩu quá dài. Mật khẩu chỉ được dài tối đa 72 byte.';
    }

    return null;
}
