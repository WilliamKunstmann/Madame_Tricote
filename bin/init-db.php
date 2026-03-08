<?php
/**
 * Script d'initialisation de la base de données
 * Crée la base madame_tricote et les tables nécessaires
 */

try {
    // Connexion au serveur MySQL sans spécifier la base de données
    $pdo = new PDO(
        'mysql:host=127.0.0.1;charset=utf8mb4',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Créer la base de données si elle n'existe pas
    $pdo->exec("CREATE DATABASE IF NOT EXISTS madame_tricote CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // Sélectionner la base de données
    $pdo->exec("USE madame_tricote");

    // Créer les tables
    $sql = "
    CREATE TABLE IF NOT EXISTS client (
       id_client INT AUTO_INCREMENT,
       nom VARCHAR(50),
       prenom VARCHAR(50),
       email VARCHAR(100),
       telephone VARCHAR(50),
       PRIMARY KEY(id_client)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

    CREATE TABLE IF NOT EXISTS atelier (
       id_atelier INT AUTO_INCREMENT,
       titre VARCHAR(50),
       date_atelier DATE,
       heure_debut TIME,
       heure_fin VARCHAR(50),
       capacite INT,
       PRIMARY KEY(id_atelier)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

    CREATE TABLE IF NOT EXISTS coaching (
       Id_coaching INT AUTO_INCREMENT,
       date_coaching DATE,
       heure_debut TIME,
       heure_fin TIME,
       id_client INT NOT NULL,
       PRIMARY KEY(Id_coaching),
       FOREIGN KEY(id_client) REFERENCES client(id_client) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

    CREATE TABLE IF NOT EXISTS participer (
       id_atelier INT,
       id_client INT,
       PRIMARY KEY(id_atelier, id_client),
       FOREIGN KEY(id_atelier) REFERENCES atelier(id_atelier) ON DELETE CASCADE,
       FOREIGN KEY(id_client) REFERENCES client(id_client) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    // Exécuter chaque statement
    foreach (explode(';', $sql) as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }

    echo "✅ Base de données et tables créées avec succès !\n";
    echo "Base de données : madame_tricote\n";
    echo "Tables : client, atelier, coaching, participer\n";

} catch (\PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
    echo "Assurez-vous que MySQL est lancé sur 127.0.0.1:3306\n";
    exit(1);
}
