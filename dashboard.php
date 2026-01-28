<!DOCTYPE html>
<html lang="fr">
<?php
include 'baf.php';
session_start();
$mat = $_SESSION['mat'] ?? null;
if (!$mat) {
  header('Location: connexion.php');
  exit;
}
$stmt = $bdd->prepare("SELECT * FROM users WHERE mat");
    $stmt -> execute();

$unreadStmt = $bdd->prepare("SELECT COUNT(*) FROM forum WHERE mat != ? AND is_read = 0");
$unreadStmt->execute([$mat]);
$unreadCount = $unreadStmt->fetchColumn();
?>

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
       
       .text-white{
           text-decoration:none;
       }
  </style>
</head>

<body>
  <div id="wrapper">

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

    <div id="page-content-wrapper" class="w-100">
      <button class="btn btn-outline-dark d-md-none" id="menu-toggle">
        <i class="fas fa-bars"></i>
      </button>

      <div class="container-fluid">
        <h1 class="fw-bold text-primary">Bienvenue, Administrateur</h1><br>

        <div class="row mb-4">
  <!-- Total Employés -->
  <div class="col-lg-4 col-md-6 mb-3">
    <div class="card card-counter bg-primary shadow">
      <div class="card-body text-center">
        <a href="employe.php" class="text-white">
          <h5 class="card-title">
            <i class="fas fa-users me-2"></i> Total Employés
          </h5>
        </a>
        <p class="display-6 fw-bold"><?php echo $nombre_employes; ?></p>
      </div>
    </div>
  </div>

  <!-- Présents -->
  <div class="col-lg-4 col-md-6 mb-3">
    <div class="card card-counter bg-success shadow">
      <div class="card-body text-center">
        <a href="present.php" class="text-white">
          <h5 class="card-title">
            <i class="fas fa-user-check me-2"></i> Présents Aujourd'hui
          </h5>
        </a>
        <p class="display-6 fw-bold"><?php echo $nombre_histo; ?></p>
      </div>
    </div>
  </div>

  <!-- Absents -->
  <div class="col-lg-4 col-md-12 mb-3">
    <div class="card card-counter bg-danger shadow">
      <div class="card-body text-center">
        <a href="send_absence_notifications.php" class="text-white">
          <h5 class="card-title">
            <i class="fas fa-user-times me-2"></i> Absents Aujourd'hui
          </h5>
        </a>
        <p class="display-6 fw-bold"><?php echo $absents; ?></p>
      </div>
    </div>
  </div>
</div>

        <section class="employee-list-table mb-4">
          <h2 class="fw-bold text-primary">Liste des Employés</h2>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
              <thead class="table-dark">
                <tr>
                  <th>Nom</th>
                  <th>Matricule</th>
                  <th>Poste</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($vif = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                  <tr>
                    <td><?= htmlspecialchars($vif['nom']) ?></td>
                    <td><?= htmlspecialchars($vif['mat']) ?></td>
                    <td><?= htmlspecialchars($vif['poste']) ?></td>
                    <td>
                      <form method="post" action="modif.php" class="d-inline">
                        <input type="hidden" name="mat" value="<?= $vif['mat'] ?>">
                        <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Modifier</button>
                      </form>
                      <form method="post" action="delete.php" class="d-inline">
                        <input type="hidden" name="mat" value="<?= $vif['mat'] ?>">
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Supprimer</button>
                      </form>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </section>

        <section class="quick-actions mb-4">
          <h2 class="fw-bold text-primary">Actions Rapides</h2><br>
          <a href="form.php" class="btn btn-sm btn-primary me-2 mb-2"><i class="fas fa-plus"></i> Ajouter un nouvel employé</a>
          <a href="fiche_paie.php" class="btn btn-sm btn-success mb-2"><i class="fas fa-file-alt"></i> Générer une fiche de paie</a>
        </section>

      </div>

      <?php include 'footer.php' ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const menuToggle = document.getElementById("menu-toggle");
    const sidebar = document.getElementById("sidebar-wrapper");

    menuToggle.addEventListener("click", () => {
      sidebar.classList.toggle("show");
    });
  </script>
</body>
</html>
