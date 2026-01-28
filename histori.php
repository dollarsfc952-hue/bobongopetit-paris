<!DOCTYPE html>
<html lang="fr">
<?php
include 'login.php';
$stmt = $bdd->prepare("SELECT * FROM pointages");
$stmt->execute();
$mat = $_SESSION['mat'] ?? null;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$unreadCount = 0;
if ($mat) {
    $unreadStmt = $bdd->prepare("SELECT COUNT(*) FROM forum WHERE mat != ? AND is_read = 0");
    $unreadStmt->execute([$mat]);
    $unreadCount = $unreadStmt->fetchColumn();
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique de Pointage</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        #wrapper {
            display: flex;
            min-height: 100vh;
        }

       

        #sidebar-wrapper .list-group-item {
            border: none;
            color: #fff;
        }

        #sidebar-wrapper .list-group-item:hover {
            background: #343a40;
        }

        #sidebar-wrapper.active {
            margin-left: -250px;
        }

        #page-content-wrapper {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        .content-wrapper {
            flex-grow: 1;
            padding: 30px 15px;
        }

        table th,
        table td {
            vertical-align: middle !important;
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

            #sidebar-wrapper.active {
                margin-left: 0;
            }

            #page-content-wrapper {
                margin-left: 0;
                padding-top: 70px;
            }

            #menu-toggle {
                display: block;
            }

            .btn-default {
                margin-left: 70%;
                border: 1px solid #111;
            }
        }

        @media (max-width: 576px) {
            .table-responsive {
                overflow-x: auto;
            }

            .btn-default {
                margin-left: 70%;
                border: 1px solid #111;
            }
        }
        /* Ajout pour badge notification */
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
    </style>
</head>

<body>
    <button class="btn btn-default" id="menu-toggle"><i class="fa fa-bars"></i></button>

    <div id="wrapper">
        <div class="bg-dark border-end" id="sidebar-wrapper">
            <div class="sidebar-heading">Mon Tableau de Bord</div>
            <div class="list-group list-group-flush">
                <a href="dashboard.php" class="list-group-item list-group-item-action bg-dark text-white">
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
                    <i class="fas fa-calendar-week"></i> Plannings Employes
                </a>
                <a href="histori.php" class="list-group-item list-group-item-action bg-primary text-white active">
                    <i class="fa fa-history"></i> Historique
                </a>
                <a href="deconnexion.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                </a>
            </div>
        </div>

        <div class="content-wrapper" id="page-content-wrapper">
            <div class="container-fluid p-0">
                <div class="text-center mb-4"><br>
                    <h1 class="fw-bold text-primary"><i class="fa fa-history me-2"></i>Historique de Pointage</h1>
                    <p class="text-muted">Suivez les historiques de pointage de chacun de vos etudiants.</p>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fa fa-list me-2"></i>Liste des pointages</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle text-center">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Matricule</th>
                                        <th>Date</th>
                                        <th>Heure d'arrivée</th>
                                        <th>Heure de départ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($vif = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
    <td><?= htmlspecialchars($vif['mat'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
    <td><?= htmlspecialchars($vif['date_jour'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
    <td><?= htmlspecialchars($vif['heure_arrivee'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
    <td><?= htmlspecialchars($vif['heure_depart'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
</tr>

                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("menu-toggle").addEventListener("click", function () {
            document.getElementById("sidebar-wrapper").classList.toggle("active");
        });
    </script>
</body>

</html>