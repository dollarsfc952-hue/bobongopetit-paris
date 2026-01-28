<!DOCTYPE html>
<?php include 'logine.php'; ?>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="logo.png">
    <title>Connexion Administrateur</title>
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
            padding: 35px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 30px;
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
            margin-top: 10px;
        }

        .btn-primary:hover {
            background-color: #6a11cb;
        }

        .terms-text {
            text-align: center;
            font-size: 0.85rem;
            color: #555;
            margin-top: 15px;
        }

        .alert {
            margin-bottom: 15px;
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

        <h2><span>C</span>onnexion</h2>
        <form action="" method="post">
            <div class="mb-3 input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" class="form-control" name="pseudo" placeholder="Pseudo" required>
            </div>

            <div class="mb-3 input-group">
                <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                <input type="text" class="form-control" name="mat" placeholder="Matricule" required>
            </div>

            <div class="mb-4 input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" class="form-control" name="mdp" placeholder="Mot de passe" required>
            </div>

            <button type="submit" class="btn btn-primary" name="valide">Se connecter</button>
        </form>
        <hr>
        

        <p class="terms-text">
            En cliquant sur Se connecter, vous acceptez les conditions d'utilisation
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>