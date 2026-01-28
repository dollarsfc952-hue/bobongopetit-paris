<?php
require 'login.php'; // connexion PDO dans $bdd

// Sécurité : éviter une notice PHP
$unreadCount = $unreadCount ?? 0;

// Récupérer les employés
$stmt = $bdd->query("SELECT mat, nom, prenom FROM users ORDER BY nom, prenom");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrateur</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        body {
            background: #f8f9fa;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        #wrapper {
            display: flex;
            flex-wrap: nowrap;
        }

        #sidebar-wrapper {
            min-width: 250px;
            max-width: 250px;
            background: #212529;
            color: #fff;
            height: 100vh;
            position: fixed;
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s ease;
        }

        #sidebar-wrapper .sidebar-heading {
            font-size: 1.2rem;
            padding: 1rem;
        }

        #sidebar-wrapper .list-group-item {
            border: none;
            color: #fff;
        }

        #sidebar-wrapper .list-group-item:hover {
            background: #343a40;
        }

        #page-content-wrapper {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        .card-counter {
            padding: 20px;
            border-radius: 10px;
            color: #fff;
            text-align: center;
        }

        .card-counter h5 {
            font-size: 1.2rem;
            font-weight: bold;
        }

        .card-counter p {
            font-size: 2rem;
            font-weight: bold;
        }

        table th,
        table td {
            vertical-align: middle !important;
            white-space: nowrap;
        }

        .table-responsive {
            overflow-x: auto;
        }

        #menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1050;
        }

        @media (max-width: 991px) {
            #sidebar-wrapper {
                margin-left: -250px;
            }

            #sidebar-wrapper.show {
                margin-left: 0;
            }

            #page-content-wrapper {
                margin-left: 0;
                padding-top: 70px;
            }

            #menu-toggle {
                display: block;
                margin-left: 70%;
            }
        }

        .notification-badge {
            position: absolute;
            top: 5px;
            right: 15px;
            background: red;
            color: white;
            font-size: 12px;
            padding: 3px 7px;
            border-radius: 50%;
        }

        .text-white {
            text-decoration: none;
        }
    </style>
</head>
<body>

<div id="wrapper">

    <!-- SIDEBAR -->
    <div id="sidebar-wrapper" class="bg-dark border-end">
        <div class="sidebar-heading">Mon Tableau de Bord</div>
        <div class="list-group list-group-flush">
            <a href="dashboard.php" class="list-group-item list-group-item-action bg-primary text-white active">
                <i class="fa fa-home"></i> Dashboard
            </a>
            <a href="employe.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-users me-2"></i> Employés
            </a>
            <a href="calcul.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-business-time"></i> Calcul des heures
            </a>
            <a href="forum.php" class="list-group-item list-group-item-action bg-dark text-white position-relative">
                <i class="fas fa-bell"></i> Forum
                <?php if ($unreadCount > 0): ?>
                    <span class="notification-badge"><?= $unreadCount ?></span>
                <?php endif; ?>
            </a>
            <a href="conge.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-file-alt"></i> Congés
            </a>
            <a href="planning_admi.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-calendar-week"></i> Plannings Employés
            </a>
            <a href="histori.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fa fa-history"></i> Historique
            </a>
            <a href="deconnexion.php" class="list-group-item list-group-item-action bg-dark text-white">
                <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
            </a>
        </div>
    </div>

    <!-- CONTENU -->
    <div id="page-content-wrapper" class="w-100">

        <button class="btn btn-outline-dark d-md-none" id="menu-toggle">
            <i class="fas fa-bars"></i>
        </button>

        <div class="container">
            <div class="card p-5 shadow-sm mx-auto" style="max-width:700px;">
                <h2 class="text-center mb-4 text-primary">🧾 Générer une Fiche de Paie</h2>

                <form action="generate_fiche.php" method="post">

                    <div class="mb-4">
                        <label for="mat" class="form-label">Sélectionner un employé</label>
                        <select class="form-select" id="mat" name="mat" required>
                            <option value="">-- Choisir un employé --</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= htmlspecialchars($user['mat']) ?>">
                                    <?= htmlspecialchars($user['nom'].' '.$user['prenom'].' ('.$user['mat'].')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Date de début</label>
                            <input type="date" class="form-control" name="periode_debut" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date de fin</label>
                            <input type="date" class="form-control" name="periode_fin" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Primes</label>
                            <input type="number" class="form-control" name="primes" value="0" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Autres gains</label>
                            <input type="number" class="form-control" name="autres" value="0" min="0">
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4 py-2">
                            Générer la fiche de paie
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById("menu-toggle").addEventListener("click", function () {
    document.getElementById("sidebar-wrapper").classList.toggle("show");
});
</script>

</body>
</html>
