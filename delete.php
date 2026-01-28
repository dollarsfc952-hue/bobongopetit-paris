<?php
include 'login.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['mat'])) {
        $matricule = $_POST['mat'];
        $stmt = $bdd->prepare("SELECT * FROM users WHERE mat = ?");
        $stmt->execute([$matricule]);
        $employe = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($employe) {
            $stmt = $bdd->prepare("DELETE FROM users WHERE mat = ?");
            $success = $stmt->execute([$matricule]);

            if ($success) {
                header("Location: dashboard.php?success=1");
                exit();
            } else {
                echo "Erreur lors de la suppression.";
            }
        } else {
            echo "Employé introuvable.";
        }
    } else {
        echo "Matricule non fourni.";
    }
} else {
    echo "Requête invalide.";
}
?>
