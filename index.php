<!DOCTYPE html>
<?php include 'configer.php'; ?>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Administrateur</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .form-container {
            background: #fff;
            padding: 30px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 700px; /* plus large */
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
            color: #333;
        }

        .form-container h2 span {
            color: #2575fc;
        }

        .input-group-text {
            background-color: #2575fc;
            color: #fff;
            border: none;
        }

        .form-control {
            padding: 10px;
        }

        .form-control:focus {
            border-color: #2575fc;
            box-shadow: none;
        }

        .btn-primary {
            background-color: #2575fc;
            border: none;
            width: 100%;
            font-weight: bold;
            padding: 12px;
        }

        .btn-primary:hover {
            background-color: #6a11cb;
        }

        .text-center a {
            color: #2575fc;
            text-decoration: none;
        }

        .text-center a:hover {
            text-decoration: underline;
        }

        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="form-container">

    <?php
        if (!empty($errorMsg)) {
            echo "<div class='alert alert-danger'>{$errorMsg}</div>";
        } elseif (!empty($successMsg)) {
            echo "<div class='alert alert-success'>{$successMsg}</div>";
        }
    ?>

    <h2><span>I</span>nscription de l'<span>A</span>dministrateur</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" name="pseudo" placeholder="Pseudo" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                    <input type="text" class="form-control" name="mat" placeholder="Matricule" required>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                    <input type="text" class="form-control" name="nom" placeholder="Nom" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                    <input type="text" class="form-control" name="prenom" placeholder="Prénom" required>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control" name="email" placeholder="Email" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                    <input type="text" class="form-control" name="tele" placeholder="Téléphone">
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-home"></i></span>
                    <input type="text" class="form-control" name="domi" placeholder="Domicile" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                    <input type="date" class="form-control" name="dat" required>
                </div>
            </div>
        </div>

        <div class="mb-4 input-group">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" class="form-control" name="mdp" placeholder="Mot de passe" required>
        </div>
         <div class="mb-4 input-group">
        <span class="input-group-text"><i class="fas fa-image"></i></span>
        <input type="file" class="form-control" name="photo" accept="image/*" required>
    </div>


        <button type="submit" class="btn btn-primary" name="validate">S'inscrire</button>
        <div class="mt-3 text-center">
            <a href="connexion.php">Se connecter</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
