<?php
header('Content-Type: application/json');
require 'login.php';

$sql = "SELECT p.mat, p.date_jour, p.heure_debut, p.heure_fin, u.prenom, u.nom
        FROM plannings p JOIN users u ON p.employe_id = u.id";
$stmt = $bdd->query($sql);
$plannings = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($plannings);
?>