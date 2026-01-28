<?php
require 'login.php';

$mat = isset($_GET['mat']) ? $_GET['mat'] : null;

if ($mat === null) {
    echo "Erreur : Le paramètre 'mat' est manquant dans la requête.";
    exit();
}

$employeId = $_POST['mat'];

$sql = "SELECT nom_fichier, chemin_serveur, type_document FROM documents WHERE mat = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$employeId]);
$documents = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($documents as $doc) {
    echo "<div>";
    echo "<a href='" . $doc['chemin_serveur'] . "' download>";
    echo htmlspecialchars($doc['nom_fichier']);
    echo "</a> - " . htmlspecialchars($doc['type_document']);
    echo "</div>";
}
?>