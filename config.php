<?php
session_start();

if (isset($_SESSION['user_id'])) {
	header('Location: ?route=index&token=' . $_SESSION['token']);
	exit;
}


try {
    $pdo = new PDO("mysql:host=localhost;dbname=contacts_app;charset=utf8", "root", "");
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>