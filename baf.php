<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$serveur = "localhost";
$dbname = "gestions";
$utilisateur = "root";
$mot_de_passe = "";


try {
    $bdd = new PDO(
        "mysql:host=$serveur;dbname=$dbname;charset=utf8",
        $utilisateur,
        $mot_de_passe,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die("Erreur connexion base de données");
}

$date_actuelle = date('Y-m-d');

/* Nombre total d'employés */
$query = $bdd->query("SELECT COUNT(*) AS total FROM users");
$nombre_employes = $query->fetch()['total'];

/* Nombre de pointages aujourd’hui */
$query = $bdd->prepare("
    SELECT COUNT(*) AS total 
    FROM pointages 
    WHERE DATE(date_jour) = :date_jour
");
$query->execute(['date_jour' => $date_actuelle]);
$nombre_histo = $query->fetch()['total'];

/* Absents */
$absents = $nombre_employes - $nombre_histo;
