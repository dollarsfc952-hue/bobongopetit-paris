<?php
require 'login.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employe_id = $_POST['employe_id'] ?? '';
    $date_jour = $_POST['date_jour'] ?? '';
    $heure_debut = $_POST['heure_debut'] ?? '';
    $heure_fin = $_POST['heure_fin'] ?? '';

    if (empty($employe_id) || empty($date_jour) || empty($heure_debut) || empty($heure_fin)) {
        die("Toutes les informations sont requises.");
    }

    try {
        $sql = "INSERT INTO plannings (employe_id, date_jour, heure_debut, heure_fin) VALUES (?, ?, ?, ?)";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([$employe_id, $date_jour, $heure_debut, $heure_fin]);

        header("Location: planning_admi.php"); 
        exit();
    } catch (PDOException $e) {
        die("Erreur lors de l'enregistrement du planning: " . $e->getMessage());
    }
}
?>