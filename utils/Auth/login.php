<?php
session_start();

require_once dirname(__DIR__, 2) . "/config/db.php";

$connectionDB = new Database();


if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    die("");
}

if (
    empty($_POST['email']) ||
    empty($_POST['password'])
) {
    $_SESSION['error'] = 'Empty Input';
    header("Location: /");
    exit();
}

$email = $_POST['email'];
$password = $_POST['password'];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Email Not Valid !';
    header("Location: /");
    exit();
}

if (strlen($password) < 6) {
    $_SESSION['error'] = 'Password must be at least 6 caracter !';
    header("Location: /");
    exit();
}


$user = $connectionDB->Login($email, $password);

if (!$user) {
    $_SESSION['error'] = 'Credentiels don\'t match !';
    header("Location: /");
    exit();
}

$_SESSION['user'] = $user;

header("Location: /home.php");
