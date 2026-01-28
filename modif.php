<?php
include 'login.php';

if (isset($_POST['mat'])) {
    $matricule = $_POST['mat'];

    $sql = "SELECT * FROM users WHERE mat = ?";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$matricule]);
    $vif = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Employé</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="fas fa-user-edit me-2"></i> Modifier les informations de l'employé</h4>
            </div>
            <div class="card-body">
                <form method="post" action="update.php" class="row g-3">
                    
                    <input type="hidden" name="mat" value="<?= htmlspecialchars($vif['mat']) ?>">

                    <div class="col-md-6">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($vif['nom']) ?>" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($vif['prenom']) ?>" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($vif['email']) ?>" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Domicile</label>
                        <input type="text" name="domi" value="<?= htmlspecialchars($vif['domi']) ?>" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Poste</label>
                        <input type="text" name="poste" value="<?= htmlspecialchars($vif['poste']) ?>" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Salaire</label>
                        <input type="text" name="salaire" value="<?= htmlspecialchars($vif['salaire']) ?>" class="form-control">
                    </div>

                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save me-2"></i> Enregistrer
                        </button>
                        <a href="employe.php" class="btn btn-secondary px-4 ms-2">
                            <i class="fas fa-times me-2"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
