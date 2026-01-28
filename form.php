<!DOCTYPE html>
<html lang="fr">
<?php include "config.php" ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="logo.png">
    <title>Ajouter un nouvel employé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="fas fa-building me-2"></i> Tableau de bord
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="employe.php">Employés</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Rapports</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="#">Déconnexion</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <?php
        if (!empty($errorMsg)) {
            echo "<div class='alert alert-danger'>{$errorMsg}</div>";
        } elseif (!empty($successMsg)) {
            echo "<div class='alert alert-success'>{$successMsg}</div>";
        }
        ?>

        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i> Ajouter un nouvel employé</h4>
            </div>
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data" class="row g-3">

                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" id="nom" name="nom" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" id="prenom" name="prenom" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="tel" class="form-label">Téléphone</label>
                        <input type="text" id="tel" name="tele" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="domi" class="form-label">Domicile</label>
                        <input type="text" id="domi" name="domi" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label for="dat" class="form-label">Date de naissance</label>
                        <input type="date" id="dat" name="dat" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label for="mat" class="form-label">Matricule</label>
                        <input type="text" id="mat" name="mat" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="poste" class="form-label">Poste</label>
                        <input type="text" id="poste" name="poste" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label for="photo" class="form-label">Photo de l'employé</label>
                        <input type="file" name="photo" class="form-control" accept="image/*" required>
                    </div>

                    <div class="col-md-6">
                        <label for="mdp" class="form-label">Mot de passe</label>
                        <input type="password" id="mdp" name="mdp" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label for="salaire" class="form-label">Salaire</label>
                        <input type="text" id="salaire" name="salaire" class="form-control" required>
                    </div>

                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-success px-4" name="validate">
                            <i class="fas fa-save me-2"></i> Ajouter l'employé
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div><br>

</body>

</html>