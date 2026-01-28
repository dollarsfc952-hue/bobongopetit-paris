<?php
date_default_timezone_set('Africa/Douala');
$serveur = "localhost";
$dbname = "gestion";
$utilisateur = "root";
$mot_de_passe = "";

try {
    $bdd = new PDO("mysql:host=$serveur;dbname=$dbname;charset=utf8", $utilisateur, $mot_de_passe);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $bdd->exec("TRUNCATE TABLE utilisateurs");

    echo "Table utilisateurs vidée avec succès à " . date('Y-m-d H:i:s');
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
