<?php
if (!defined('MK_APP') || !in_array($page, ['login', 'register', 'profile'], true)) {
    http_response_code(404);
    exit;
}

function openDashboard(string $role): void {
    if ($role === 'ADMIN') {
        redirectTo('admindashboard.php');
    }
    redirectTo('home.php');
}

function validEmail(string $email): bool {
    return strlen($email) <= 150 && filter_var($email, FILTER_VALIDATE_EMAIL);
}

// FR-02: The login form calls its email input "username".
function loginAccount(): void {
    $email = strtolower(trim(field('username')));
    $password = field('password');
    if (!validEmail($email) || strlen($password) > 72 || str_contains($password, chr(0))) {
        return;
    }

    $sql = 'SELECT user_id, password_hash, role_name
            FROM users JOIN roles USING (role_id) WHERE email = ?';
    $account = queryDB($sql, [$email])->fetch();
    if (!$account || !in_array($account['role_name'], ['RESIDENT', 'ADMIN'], true)) {
        return;
    }

    $hash = $account['password_hash'];
    if (!password_verify($password, $hash)) {
        return;
    }

    if (password_needs_rehash($hash, PASSWORD_BCRYPT)) {
        $newHash = password_hash($password, PASSWORD_BCRYPT);
        $sql = 'UPDATE users SET password_hash = ? WHERE user_id = ? AND password_hash = ?';
        queryDB($sql, [$newHash, $account['user_id'], $hash]);
    }

    // Start a fresh login session. session.php reloads the role on each request.
    session_regenerate_id(true);
    $_SESSION = [];
    $_SESSION['user_id'] = $account['user_id'];
    $_SESSION['last_activity'] = time();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    openDashboard($account['role_name']);
}

function validContactText(string $value, int $limit): bool {
    if (!mb_check_encoding($value, 'UTF-8') || mb_strlen($value) > $limit) {
        return false;
    }
    return preg_match('/\S/u', $value) && !preg_match('/[[:cntrl:]]/', $value);
}

function validPhone(string $phone): bool {
    $digits = preg_replace('/[^0-9]/', '', $phone);
    $allowedFormat = preg_match('/^[+]?[0-9 ()-]+$/D', $phone);
    return $allowedFormat && strlen($phone) <= 20 && strlen($digits) >= 7;
}

if ($user && $page !== 'profile') {
    openDashboard($user['role_name']);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}

if ($page === 'login') {
    // Successful login redirects. Use the same message for all failures.
    loginAccount();
    $notice = 'Incorrect email or password.';
    return;
}

$name = trim(field('fullname'));
$address = trim(field('address'));
$phone = trim(field('phone'));
if (!validContactText($name, 100) || !validContactText($address, 255)) {
    $notice = 'Enter your name (up to 100 characters) and address (up to 255).';
    return;
}
if (!validPhone($phone)) {
    $notice = 'Enter a valid phone number with at least seven digits.';
    return;
}

// FR-04: Get the owner ID from the authenticated session, never from the form.
if ($page === 'profile') {
    $sql = 'UPDATE users SET name = ?, address = ?, phone_no = ? WHERE user_id = ?';
    queryDB($sql, [$name, $address, $phone, $user['user_id']]);
    $_SESSION['notice'] = 'Your profile was updated.';
    redirectTo('profile.php');
}

// FR-01: Only the registration form reaches this point.
$email = strtolower(trim(field('email')));
if (!validEmail($email)) {
    $notice = 'Enter a valid email address.';
    return;
}

$password = field('password');
$validLength = mb_strlen($password) >= 8 && strlen($password) <= 72;
$validText = mb_check_encoding($password, 'UTF-8') && !str_contains($password, chr(0));
if (!$validLength || !$validText || $password !== field('confirmPassword')) {
    $notice = 'Use matching passwords with at least 8 characters and at most 72 bytes.';
    return;
}

// Use the RESIDENT even if someone submits a different role in the form.
$hash = password_hash($password, PASSWORD_BCRYPT);
$sql = "INSERT INTO users (name, email, password_hash, address, phone_no, role_id)
        SELECT ?, ?, ?, ?, ?, role_id FROM roles WHERE role_name = 'RESIDENT'";
try {
    $insert = queryDB($sql, [$name, $email, $hash, $address, $phone]);
    if (!$insert->rowCount()) {
        throw new RuntimeException('Missing resident role');
    }
} catch (PDOException $error) {
    if (($error->errorInfo[1] ?? null) !== 1062) {
        throw $error;
    }
    $notice = 'This email is already registered.';
    return;
}
$_SESSION['notice'] = 'Registration successful. Please sign in.';
redirectTo('login.php');
