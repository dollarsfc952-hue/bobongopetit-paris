<!DOCTYPE html>
<html lang="fr">
<?php
require 'login.php';
$sql_users = "SELECT id, prenom, nom FROM users";
$stmt_users = $bdd->query($sql_users);
$users = $stmt_users->fetchAll(PDO::FETCH_ASSOC);

$sql_plannings = "SELECT p.id, p.date_jour, p.heure_debut, p.heure_fin, u.prenom, u.nom
                  FROM plannings p
                  JOIN users u ON p.employe_id = u.id
                  ORDER BY p.date_jour, p.heure_debut";
$stmt_plannings = $bdd->query($sql_plannings);
$plannings = $stmt_plannings->fetchAll(PDO::FETCH_ASSOC);

$mat = $_SESSION['mat'] ?? null; // on récupère la variable de session avant usage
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
    <title>Gestion des Plannings</title>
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
        table th, table td {
            vertical-align: middle !important;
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
            .btn-sm {
                font-size: 0.75rem;
                margin-bottom: 3px;
                padding: 0.2rem 0.4rem;
            }
            .form-label {
                font-size: 0.9rem;
            }
            .form-select, .form-control {
                font-size: 0.9rem;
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
        <a href="planning_admi.php" class="list-group-item list-group-item-action bg-primary text-white active">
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

        <div class="content-wrapper" id="page-content-wrapper">
            <div class="text-center mb-4">
                <h1 class="fw-bold text-primary"><i class="fa-solid fa-calendar me-2"></i>Gestion des Plannings</h1>
                <h6 class="card-subtitle mb-2 text-muted">Établissez un planning de chacun de vos employés.</h6>
            </div>

            <div class="container-fluid p-0">

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fa-solid fa-calendar-plus me-2"></i>Ajouter un planning</h5>
                    </div>
                    <div class="card-body">
                        <form class="row g-3" action="save_planning.php" method="POST">
                            <div class="col-md-4 col-12">
                                <label class="form-label">Employé</label>
                                <select name="employe_id" class="form-select" required>
                                    <option value="">Sélectionner un employé</option>
                                    <?php foreach ($users as $user): ?>
                                        <option value="<?= htmlspecialchars($user['id']) ?>">
                                            <?= htmlspecialchars($user['nom'] . ' ' . $user['prenom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label">Date</label>
                                <input type="date" name="date_jour" class="form-control" required>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="form-label">Heure début</label>
                                <input type="time" name="heure_debut" class="form-control" required>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="form-label">Heure fin</label>
                                <input type="time" name="heure_fin" class="form-control" required>
                            </div>
                            <div class="col-md-1 col-6 d-flex align-items-end">
                                <button type="submit" class="btn btn-success w-100"><i class="fa fa-save"></i></button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fa-solid fa-calendar-days me-2"></i>Plannings actuels</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead class="table-dark text-center">
                                    <tr>
                                        <th>Employé</th>
                                        <th>Date</th>
                                        <th>Heure de début</th>
                                        <th>Heure de fin</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <?php foreach ($plannings as $planning): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($planning['nom'] . ' ' . $planning['prenom']) ?></td>
                                            <td><?= htmlspecialchars($planning['date_jour']) ?></td>
                                            <td><?= htmlspecialchars($planning['heure_debut']) ?></td>
                                            <td><?= htmlspecialchars($planning['heure_fin']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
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
        document.getElementById("menu-toggle").addEventListener("click", function() {
            document.getElementById("sidebar-wrapper").classList.toggle("active");
        });
    </script>
</body>
</html>
