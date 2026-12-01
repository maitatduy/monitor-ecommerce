<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../includes/functions.php';

function ask(string $question): string
{
    echo $question;
    $answer = fgets(STDIN);

    return $answer === false ? '' : rtrim($answer, "\r\n");
}

function stop(string $message): never
{
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
}

$email = strtolower(trim(ask('Email: ')));
$error = validate_email($email);

if ($error !== null) {
    stop($error);
}

$user = fetch_one('SELECT id, full_name, role FROM users WHERE email = :email', ['email' => $email]);
$full_name = $user['full_name'] ?? '';

if ($user !== null) {
    echo "Email này đã có tài khoản. Tiếp tục sẽ đổi mật khẩu và cấp quyền admin." . PHP_EOL;

    if (ask('Nhập YES để tiếp tục: ') !== 'YES') {
        stop('Đã hủy.');
    }
} else {
    $full_name = trim(ask('Full name: '));

    if (!mb_check_encoding($full_name, 'UTF-8')) {
        stop('Terminal không gửi đúng tiếng Việt. Hãy nhập tên không dấu, sau đó sửa lại trong trang tài khoản.');
    }

    $error = validate_full_name($full_name);

    if ($error !== null) {
        stop($error);
    }
}

echo 'Mật khẩu sẽ hiện trên màn hình khi bạn nhập.' . PHP_EOL;
$password = ask('Password: ');
$error = validate_new_password($password);

if ($error !== null) {
    stop($error);
}

if (!hash_equals($password, ask('Password again: '))) {
    stop('Hai mật khẩu không giống nhau.');
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

if ($user !== null) {
    run_query(
        "UPDATE users SET password_hash = :password_hash, role = 'admin' WHERE id = :id",
        ['password_hash' => $password_hash, 'id' => $user['id']]
    );
} else {
    run_query(
        "INSERT INTO users (full_name, email, password_hash, role) VALUES (:full_name, :email, :password_hash, 'admin')",
        ['full_name' => $full_name, 'email' => $email, 'password_hash' => $password_hash]
    );
}

echo 'Đã lưu tài khoản admin.' . PHP_EOL;
