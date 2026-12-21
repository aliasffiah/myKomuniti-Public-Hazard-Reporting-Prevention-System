<?php
if (!defined('MK_APP')) { http_response_code(404); exit; }
if (!in_array($page,['profile','login','register'],true)) { http_response_code(404); exit; }
if ($page !== 'profile' && $user) redirectTo($admin?'admindashboard.php':'home.php');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

$email = strtolower(trim(field($page==='login'?'username':'email')));
$password = field('password');
if ($page==='login') {
    $account = queryDB('SELECT user_id,password_hash,role_name FROM users JOIN roles USING(role_id) WHERE email=?',[$email])->fetch();
    if (!$account || !in_array($account['role_name'],['RESIDENT','ADMIN'],true)
        || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>150
        || strlen($password)>72 || str_contains($password,chr(0)) || !password_verify($password,$account['password_hash'])) {
        $notice = 'Incorrect email or password.';
        return;
    }
    if (password_needs_rehash($account['password_hash'], PASSWORD_BCRYPT)) {
        queryDB('UPDATE users SET password_hash=? WHERE user_id=? AND password_hash=?',
            [password_hash($password,PASSWORD_BCRYPT),$account['user_id'],$account['password_hash']]);
    }
    session_regenerate_id(true);
    $_SESSION = ['last_activity'=>time(),'user_id'=>$account['user_id'],'csrf'=>bin2hex(random_bytes(32))];
    redirectTo($account['role_name']==='ADMIN'?'admindashboard.php':'home.php');
}

$name = trim(field('fullname'));
$address = trim(field('address'));
$phone = trim(field('phone'));
if (!mb_check_encoding([$name,$address], 'UTF-8') || !preg_match('/\S/u',$name)
    || !preg_match('/\S/u',$address) || preg_match('/[[:cntrl:]]/',$name.$address) || mb_strlen($name)>100 || mb_strlen($address)>255) {
    $notice = 'Enter your name (up to 100 characters) and address (up to 255).';
    return;
}
if (!preg_match('/^[+]?[0-9 ()-]{7,20}$/D',$phone) || strlen($phone)>20 || strlen(preg_replace('/[^0-9]/','',$phone))<7) {
    $notice = 'Enter a valid phone number with at least seven digits.';
    return;
}
if ($page==='profile') {
    queryDB('UPDATE users SET name=?,address=?,phone_no=? WHERE user_id=?',[$name,$address,$phone,$user['user_id']]);
    $_SESSION['notice']='Your profile was updated.';
    redirectTo('profile.php');
}
if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>150) {
    $notice='Enter a valid email address.';
    return;
}
if (!mb_check_encoding($password,'UTF-8') || mb_strlen($password)<8 || strlen($password)>72 || str_contains($password,chr(0)) || $password!==field('confirmPassword')) {
    $notice='Use matching passwords with at least 8 characters and at most 72 bytes.';
    return;
}
try {
    $insert = queryDB("INSERT INTO users(name,email,password_hash,address,phone_no,role_id)
        SELECT ?,?,?,?,?,role_id FROM roles WHERE role_name='RESIDENT'",
        [$name,$email,password_hash($password,PASSWORD_BCRYPT),$address,$phone]);
    if (!$insert->rowCount()) throw new RuntimeException('Missing resident role');
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? null)!==1062) throw $e;
    $notice='This email is already registered.';
    return;
}
$_SESSION['notice']='Registration successful. Please sign in.';
redirectTo('login.php');
