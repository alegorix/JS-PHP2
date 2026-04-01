<?php
// Connexion BDD (à adapter avec tes identifiants)
$pdo = new PDO('mysql:host=localhost;dbname=js', 'root', 'root');

// On récupère l'ID envoyé par Fetch (on simule l'ID 1 pour l'exemple)
$id_article = $_GET['id'] ?? 1;

// 1. On incrémente les likes en SQL
$stmt = $pdo->prepare("UPDATE articles SET likes = likes + 1 WHERE id = ?");
$stmt->execute([$id_article]);

// 2. On récupère la nouvelle valeur pour confirmer au JS
$stmt = $pdo->prepare("SELECT likes FROM articles WHERE id = ?");
$stmt->execute([$id_article]);
$article = $stmt->fetch();

// 3. On répond en JSON
echo json_encode(['nouveauTotal' => $article['likes']]);