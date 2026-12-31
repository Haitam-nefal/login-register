<?php

require_once dirname(__DIR__, 2) . "/config/db.php";

$connectionDB = new Database();

session_start();

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    die("");
}

if (
    empty($_POST['firstName']) ||
    empty($_POST['lastName']) ||
    empty($_POST['email']) ||
    empty($_POST['password']) ||
    empty($_POST['password_confirmation'])
) {
    $_SESSION['error'] = 'Empty Input';
    header("Location: /");
    exit();
}

$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$email = $_POST['email'];
$password = $_POST['password'];
$password_confirmation = $_POST['password_confirmation'];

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

if ($password !== $password_confirmation) {
    $_SESSION['error'] = 'Password don\'t match password confirmation !';
    header("Location: /");
    exit();
}

$connectionDB->createUser($firstName, $lastName, $email, $password);

header("Location: /");