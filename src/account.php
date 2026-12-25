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
    if (strlen($email) > 150) {
        return false;
    }
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// FR-02. The username field holds the email.
function loginAccount(): void {
    $email = strtolower(trim(field('username')));
    $password = field('password');
    // Bcrypt accepts up to 72 bytes.
    if (!validEmail($email)) {
        return;
    }
    if (strlen($password) > 72 || str_contains($password, chr(0))) {
        return;
    }

    $sql = 'SELECT user_id, password_hash, role_name
            FROM users JOIN roles USING (role_id) WHERE email = ?';
    $account = queryDB($sql, [$email])->fetch();
    if (!$account || !in_array($account['role_name'], ['RESIDENT', 'ADMIN'], true)) {
        return;
    }

    // Check the password against its saved hash.
    $hash = $account['password_hash'];
    if (!password_verify($password, $hash)) {
        return;
    }

    // Update old hashes after a successful login.
    if (password_needs_rehash($hash, PASSWORD_BCRYPT)) {
        $newHash = password_hash($password, PASSWORD_BCRYPT);
        $sql = 'UPDATE users SET password_hash = ? WHERE user_id = ? AND password_hash = ?';
        queryDB($sql, [$newHash, $account['user_id'], $hash]);
    }

    // Start a new session after login.
    session_regenerate_id(true);
    $_SESSION = [];
    $_SESSION['user_id'] = $account['user_id'];
    $_SESSION['last_activity'] = time();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    openDashboard($account['role_name']);
}

function validContactText(string $value, int $limit): bool {
    if (!mb_check_encoding($value, 'UTF-8')) {
        return false;
    }
    if (mb_strlen($value) > $limit) {
        return false;
    }
    $hasText = preg_match('/\S/u', $value);
    $hasControlCharacters = preg_match('/[[:cntrl:]]/', $value);
    return $hasText && !$hasControlCharacters;
}

function validPhone(string $phone): bool {
    // Count digits separately. Spaces count toward the 20-character limit.
    $digits = preg_replace('/[^0-9]/', '', $phone);
    $allowedFormat = preg_match('/^[+]?[0-9 ()-]+$/D', $phone);
    if (!$allowedFormat || strlen($phone) > 20) {
        return false;
    }
    return strlen($digits) >= 7;
}

// Only process submitted forms.
if ($user && $page !== 'profile') {
    openDashboard($user['role_name']);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}

if ($page === 'login') {
    // Use one error message for all failed logins.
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

// FR-04. Get the user ID from the session.
if ($page === 'profile') {
    $sql = 'UPDATE users SET name = ?, address = ?, phone_no = ? WHERE user_id = ?';
    queryDB($sql, [$name, $address, $phone, $user['user_id']]);
    $_SESSION['notice'] = 'Your profile was updated.';
    redirectTo('profile.php');
}

// FR-01. Handle registration.
$email = strtolower(trim(field('email')));
if (!validEmail($email)) {
    $notice = 'Enter a valid email address.';
    return;
}

$password = field('password');
// Check the minimum in characters and the bcrypt limit in bytes.
$characterCount = mb_strlen($password);
$byteCount = strlen($password);
$validLength = $characterCount >= 8 && $byteCount <= 72;
$validText = mb_check_encoding($password, 'UTF-8') && !str_contains($password, chr(0));
if (!$validLength || !$validText || $password !== field('confirmPassword')) {
    $notice = 'Use matching passwords with at least 8 characters and at most 72 bytes.';
    return;
}

// New accounts always get the resident role.
$hash = password_hash($password, PASSWORD_BCRYPT);
$sql = "INSERT INTO users (name, email, password_hash, address, phone_no, role_id)
        SELECT ?, ?, ?, ?, ?, role_id FROM roles WHERE role_name = 'RESIDENT'";
try {
    $insert = queryDB($sql, [$name, $email, $hash, $address, $phone]);
    if (!$insert->rowCount()) {
        throw new RuntimeException('Missing resident role');
    }
} catch (PDOException $error) {
    // MySQL error 1062 means this email is taken.
    if (($error->errorInfo[1] ?? null) !== 1062) {
        throw $error;
    }
    $notice = 'This email is already registered.';
    return;
}
$_SESSION['notice'] = 'Registration successful. Please sign in.';
redirectTo('login.php');
