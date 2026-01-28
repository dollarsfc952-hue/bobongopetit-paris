<!DOCTYPE html>
<html lang="fr">
<?php
include 'login.php';

if (isset($_GET['mat'])) {
   $matricule = $_GET['mat'];

   $stmt = $bdd->prepare("SELECT * FROM users WHERE mat = ?");
   $stmt->execute([$matricule]);
   $vif = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
   die("Aucun employé sélectionné !");
}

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
   <title>Profil Employé</title>
    <link rel="icon" type="image/png" href="logo.png">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
   <link rel="stylesheet" href="admin.css">
   <style>
      body {
         background: #f8f9fa;
      }

      #wrapper {
         display: flex;
         width: 100%;
      }

      #sidebar-wrapper {
         min-width: 250px;
         color: #fff;
         max-width: 250px;
         background: #212529;
         transition: all 0.3s ease;
      }

      #sidebar-wrapper .list-group-item {
         border: none;
      }

      #sidebar-wrapper.active {
         margin-left: -250px;
      }

      #page-content-wrapper {
         flex: 1;
         padding: 20px;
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

      .card-counter {
         padding: 20px;
         border-radius: 10px;
         color: #fff;
      }

      .card-counter .card-body {
         text-align: center;
      }

      .card-counter h5 {
         font-size: 1.2rem;
         color: #fff;
         font-family: sans-serif;
      }

      .card-counter p {
         font-size: 2rem;
         font-weight: bold;
      }

      table th,
      table td {
         vertical-align: middle !important;
      }

      .quick-actions a button {
         margin-right: 10px;
      }

      .btn-sm {
         font-size: 0.75rem;
         margin-bottom: 10px;
         padding: 0.25rem 0.5rem;
      }

      #menu-toggle {
         position: absolute;

         top: 15px;
         left: 15px;
         z-index: 1050;
         display: none;
      }

      @media (max-width: 768px) {
         #menu-toggle {
            display: block;
         }

         #sidebar-wrapper {
            position: fixed;
            height: 100%;
            z-index: 1040;
            margin-left: -250px;
         }

         #sidebar-wrapper.active {
            margin-left: -250px;
         }

         #page-content-wrapper {
            padding-top: 60px;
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

<body class="bg-light">

   <div class="d-flex">

      <div class="bg-dark border-end min-vh-100" id="sidebar-wrapper" style="width: 250px;">
        <div class="bg-dark border-end" id="sidebar-wrapper">
            <div class="sidebar-heading">Mon Tableau de Bord</div>
            <div class="list-group list-group-flush">
                <a href="dashboard.php" class="list-group-item list-group-item-action  bg-dark text-white ">
                    <i class="fa fa-home"></i> Dashboard
                </a>
                <a href="employe.php" class="list-group-item list-group-item-action bg-primary text-white  active">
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
      </div>

      <div class="container py-5">
         <?php if ($vif): ?>
            <div class="card shadow-lg">
               <div class="card-header bg-primary text-white">
                  <h4 class="mb-0">
                     <i class="fas fa-user me-2"></i>
                     <?= htmlspecialchars($vif['nom']) ?>    <?= htmlspecialchars($vif['prenom']) ?>
                  </h4>
               </div>
               <div class="card-body">
                  <div class="row">
                     <div class="col-md-4 text-center">
                        <?php if (!empty($vif['photo_path'])): ?>
                           <img src="<?= htmlspecialchars($vif['photo_path']) ?>" alt="Photo de l'employé"
                              class="img-fluid rounded shadow-sm mb-3" style="height:350px;width:450px;">
                        <?php else: ?>
                           <p class="text-muted fst-italic">Aucune photo disponible</p>
                        <?php endif; ?>
                     </div>

                     <div class="col-md-8">
                        <ul class="list-group list-group-flush">
                           <li class="list-group-item"><strong>Email :</strong> <?= htmlspecialchars($vif['email']) ?></li>
                           <li class="list-group-item"><strong>Date de naissance :</strong>
                              <?= htmlspecialchars($vif['dat']) ?></li>
                           <li class="list-group-item"><strong>Téléphone :</strong> <?= htmlspecialchars($vif['tele']) ?>
                           </li>
                           <li class="list-group-item"><strong>Domicile :</strong> <?= htmlspecialchars($vif['domi']) ?>
                           </li>
                           <li class="list-group-item"><strong>Poste :</strong> <?= htmlspecialchars($vif['poste']) ?></li>
                           <li class="list-group-item"><strong>Matricule :</strong> <?= htmlspecialchars($vif['mat']) ?>
                           </li>
                           <li class="list-group-item"><strong>Salaire :</strong> <?= htmlspecialchars($vif['salaire']) ?>
                              $</li>
                        </ul><br><br><br>

                        <div class="mt-4 d-flex justify-content-end gap-2">
                           <a href="employe.php" class="btn btn-secondary">
                              <i class="fas fa-arrow-left"></i> Retour
                           </a>
                           <form method="post" action="modif.php">
                              <input type="hidden" name="mat" value="<?= $vif['mat'] ?>">
                              <button class="btn btn-warning">
                                 <i class="fas fa-edit me-2"></i> Modifier
                              </button>
                           </form>

                           <form method="post" action="delete.php"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer cet employé ?');">
                              <input type="hidden" name="mat" value="<?= $vif['mat'] ?>">
                              <button class="btn btn-danger">
                                 <i class="fas fa-trash me-2"></i> Supprimer
                              </button>
                           </form>
                           
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         <?php else: ?>
            <div class="alert alert-danger">Employé introuvable !</div>
         <?php endif; ?>
      </div>
   </div>
   <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
      <div class="alert alert-success">
         Employé supprimé avec succès !
      </div>
   <?php endif; ?>



</body>
      
</html>