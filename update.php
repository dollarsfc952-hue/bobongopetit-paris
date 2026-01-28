<?php
include 'login.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $matric = $_POST['mat'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $dom = $_POST['domi'];
    $poste = $_POST['poste'];
    $post = $_POST['salaire'];

    $sql = "UPDATE users SET nom=?, prenom=?, email=?, domi=?, poste=?, salaire=? WHERE mat=?";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$nom, $prenom, $email, $dom, $poste, $post, $matric]);

    $success = true;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mise à jour Employé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <?php if (!empty($success)) : ?>
                <div class="alert alert-success text-center shadow-sm rounded">
                    ✅ Employé modifié avec succès.
                </div>
                <div class="text-center mt-3">
                    <a href="employe.php" class="btn btn-primary">
                        Retour à la liste
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>
