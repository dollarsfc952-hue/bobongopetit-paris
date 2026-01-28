<?php
include 'forumAction.php';

$id = (int)($_GET['id'] ?? 0);
$download = isset($_GET['download']);

$stmt = $bdd->prepare("SELECT fichier, filename, mimetype FROM forum WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row && $row['fichier']) {

    // Tentative de décompression
    $data = @gzuncompress($row['fichier']);

    // Si échec → fichier non compressé
    if ($data === false) {
        $data = $row['fichier'];
    }

    // Entêtes HTTP
    if ($download) {
        header("Content-Type: application/octet-stream");
        header("Content-Disposition: attachment; filename=\"" . basename($row['filename']) . "\"");
    } else {
        header("Content-Type: " . $row['mimetype']);
        header("Content-Disposition: inline; filename=\"" . basename($row['filename']) . "\"");
    }

    // Désactiver le cache
    header("Expires: 0");
    header("Cache-Control: must-revalidate");
    header("Pragma: public");
    header("Content-Length: " . mb_strlen($data, '8bit')); // IMPORTANT

    // Envoi du fichier
    echo $data;
    exit;
}

echo "Fichier introuvable.";
?>
