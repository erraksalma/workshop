<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3309;dbname=espace_membre;charset=utf8mb4", "root", "root");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
catch (PDOException $e) {
die("Connexion à la base impossible.");
}