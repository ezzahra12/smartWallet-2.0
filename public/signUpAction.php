<?php
session_start();

require "../config/database.php";
require "../models/User.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name     = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    
    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $_SESSION['error'] = "Tous les champs sont obligatoires";
        header("Location: signUp.php");
        exit;
    }

    if ($password !== $confirm) {
        $_SESSION['error'] = "Les mots de passe ne correspondent pas";
        header("Location: signUp.php");
        exit;
    }

    $pdo = Database::getConnexion();
    $user = new User();

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        $_SESSION['error'] = "Cet email est déjà utilisé";
        header("Location: signUp.php");
        exit;
    }

    if ($user->register($name, $email, $password)) {
        header("Location: ../index.php");
        exit;
    } else {
        $_SESSION['error'] = "Erreur lors de l'inscription";
        header("Location: signUp.php");
        exit;
    }
}
