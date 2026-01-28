<?php
include 'login.php';
$stmt = $bdd->prepare("SELECT * FROM pointages");
$stmt->execute();
$employes = $stmt;
$unreadCount = 0;
$mat ="";
if ($mat) {
    $unreadStmt = $bdd->prepare("SELECT COUNT(*) FROM forum WHERE mat != ? AND is_read = 0");
    $unreadStmt->execute([$mat]);
    $unreadCount = $unreadStmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employés Présents</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        #sidebar-wrapper {
            min-width: 250px;
            max-width: 250px;
            background-color: #343a40;
            color: white;
            position: fixed;
            height: 100%;
            padding-top: 1rem;
            transition: 0.3s;
            z-index: 1000;
        }

        #sidebar-wrapper .list-group-item {
            border: none;
            background: transparent;
            color: #fff;
            font-weight: 500;
        }

        #sidebar-wrapper .list-group-item:hover {
            background-color: #495057;
        }

        #page-content-wrapper {
            margin-left: 250px;
            padding: 2rem;
            transition: 0.3s;
        }

        .table thead {
            background-color: #0d6efd;
            color: white;
        }

        .table tbody tr:hover {
            background-color: #e9f5ff;
        }

        .header-title {
            margin-bottom: 2rem;
        }

        .card-counter {
            background-color: #0d6efd;
            color: #fff;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 1rem;
        }

        .card-counter h5 {
            margin: 0;
            font-size: 1rem;
        }

        .card-counter p {
            font-size: 1.5rem;
            font-weight: bold;
        }

        #menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1050;
            background: #0d6efd;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 8px 12px;
            font-size: 1.2rem;
        }

        @media (max-width:768px) {
            #sidebar-wrapper {
                margin-left: -250px;
                position: fixed;
            }

            #sidebar-wrapper.active {
                margin-left: 0;
            }

            #page-content-wrapper {
                margin-left: 0;
                padding: 1rem;
            }

            #menu-toggle {
                display: block;
            }

             .btn-default {
                margin-left: 70%;
                border: 1px solid #111;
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

    </style>
</head>

<body>
    <button id="menu-toggle" class="btn btn-default"><i class="fas fa-bars"></i></button>
     <div class="bg-dark border-end" id="sidebar-wrapper">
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
          <i class="fas fa-calendar-week"></i> Plannings Employes
        </a>
        <a href="histori.php" class="list-group-item list-group-item-action bg-dark text-white">
          <i class="fa fa-history"></i> Historique
        </a>
        <a href="deconnexion.php" class="list-group-item list-group-item-action bg-dark text-white">
          <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
        </a>
      </div>
    </div>

    <div id="page-content-wrapper"><br><br>
        <h1 class="text-center header-title">Liste des Employés Présents</h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Matricule</th>
                        <th>Date</th>
                        <th>Heure d'arrivée</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $employes->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['mat']) ?></td>
                            <td><?= htmlspecialchars($row['date_jour']) ?></td>
                            <td><?= htmlspecialchars($row['heure_arrivee']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar-wrapper');
        menuToggle.addEventListener('click', () => { sidebar.classList.toggle('active'); });
    </script>
</body>

</html>