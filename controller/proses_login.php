<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$remember = isset($_POST['remember']);

$validUsers = [
    'admin' => 'admin123',
    'user'  => 'user1234',
];

if ($username === '' || $password === '') {
    header('Location: ../login.php?error=1');
    exit;
}

if (isset($validUsers[$username]) && $validUsers[$username] === $password) {
    $_SESSION['logged_in'] = true;
    $_SESSION['username'] = $username;

    if ($remember) {
        setcookie('remembered_username', $username, time() + (86400 * 30), '/');
    } else {
        if (isset($_COOKIE['remembered_username'])) {
            setcookie('remembered_username', '', time() - 3600, '/');
        }
    }

    header('Location: ../index.php');
    exit;
}

header('Location: ../login.php?error=1');
exit;
