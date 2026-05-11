<?php
$host     = '10.0.50.10';
$dbname   = 'aeroclub';
$user     = 'aeroclub_user';
$password = 'Aeroclub!';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Hash automatique des mots de passe en clair au premier lancement
// Un hash bcrypt commence toujours par $2y$ ou $2a$ — si ce n'est pas le cas, on hashe
try {
    $membres = $pdo->query("SELECT id, mot_de_passe FROM membres")->fetchAll();
    foreach ($membres as $m) {
        if (!str_starts_with($m['mot_de_passe'], '$2')) {
            $hash = password_hash($m['mot_de_passe'], PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("UPDATE membres SET mot_de_passe = ? WHERE id = ?");
            $stmt->execute([$hash, $m['id']]);
        }
    }
} catch (Exception $e) {
    // Silencieux — ne bloque pas l'appli si la table n'existe pas encore
}
